<?php

namespace App\Http\Controllers;

use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Sheets as GoogleSheets;
use Google\Service\Sheets\ValueRange;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = new GoogleClient();
        $this->client->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $this->client->addScope([
            GoogleDrive::DRIVE_FILE,
            GoogleSheets::SPREADSHEETS,
            'openid',
            'email',
            'profile'
        ]);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('select_account consent');

        // Load token from file if exists
        $tokenPath = storage_path('app/google_token.json');
        if (file_exists($tokenPath)) {
            $token = json_decode(file_get_contents($tokenPath), true);
            $this->client->setAccessToken($token);

            if ($this->client->isAccessTokenExpired()) {
                $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
                file_put_contents($tokenPath, json_encode($this->client->getAccessToken()));
            }
        }
    }

    // Step 1: Redirect user to Google OAuth
    public function login()
    {
        return redirect($this->client->createAuthUrl());
    }

    // Step 2: Handle callback and store token in file
    public function callback(Request $request)
    {
        $code = $request->get('code');
        $accessToken = $this->client->fetchAccessTokenWithAuthCode($code);

        // Save token into file instead of session
        file_put_contents(storage_path('app/google_token.json'), json_encode($accessToken));

        return redirect('/upload-form')->with('success', 'Google login successful!');
    }

    // Step 3: Upload PDF + Append to Google Sheet
    public function uploadPDF(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // check token again
        $tokenPath = storage_path('app/google_token.json');
        if (!file_exists($tokenPath)) {
            return redirect('/google/login')->with('error', 'Google login required.');
        }

        $token = json_decode(file_get_contents($tokenPath), true);
        $this->client->setAccessToken($token);

        if ($this->client->isAccessTokenExpired()) {
            $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
            file_put_contents($tokenPath, json_encode($this->client->getAccessToken()));
        }

        // Upload PDF (optional)
        $fileLink = null;
        $fileName = null;

        if ($request->hasFile('pdf')) {
            $pdfFile = $request->file('pdf');
            $driveService = new GoogleDrive($this->client);

            $fileMetadata = new \Google\Service\Drive\DriveFile([
                'name' => $pdfFile->getClientOriginalName(),
                'parents' => [env('GOOGLE_DRIVE_FOLDER_ID')]
            ]);

            $content = file_get_contents($pdfFile->getPathname());

            $file = $driveService->files->create($fileMetadata, [
                'data' => $content,
                'mimeType' => 'application/pdf',
                'uploadType' => 'multipart'
            ]);

            $fileLink = 'https://drive.google.com/file/d/' . $file->id . '/view?usp=sharing';
            $fileName = $pdfFile->getClientOriginalName();
        }

        date_default_timezone_set('Asia/Dhaka');
        // $timestamp = date('Y-m-d h:i:s A');

        // Append to Google Sheet
        $sheetService = new GoogleSheets($this->client);
        $sheetId = env('GOOGLE_SHEET_ID');

        $values = [
            [
                $request->name,
                $request->email,
                $request->phone,
                date('Y-m-d h:i:s A'),

                $fileLink ? '=HYPERLINK("' . $fileLink . '","' . $fileName . '")' : ''
            ]
        ];

        $body = new ValueRange(['values' => $values]);
        $sheetService->spreadsheets_values->append(
            $sheetId,
            'Google Sheet 1', // sheet name
            $body,
            ['valueInputOption' => 'USER_ENTERED']
        );

        return back()->with('success', 'Data uploaded & Sheet updated!');
    }
}





