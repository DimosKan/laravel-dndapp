<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FileUploadController extends Controller
{
    public function showUploadForm()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimetypes:video/*|mimes:mp4,mov,avi,wmv,mpeg', 
            ]);

            if ($request->file('file')->isValid()) {
                $request->file('file')->store('uploads');
                return redirect()->back()->with('success', 'File uploaded successfully.');
            }

            throw ValidationException::withMessages(['file' => 'The file is not valid.']);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'File upload failed: ' . $e->getMessage());
        }
    }
}
