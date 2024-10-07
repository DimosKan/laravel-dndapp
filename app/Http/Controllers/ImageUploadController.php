<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ImageUpload;
use Session;

class ImageUploadController extends Controller
{
    

    public function uploadform()
    {
        return view('imageUploadForm');
    }

    public function uploadImage(Request $request)
    {

        $request->validate([
            'image' => 'required|mimes:jpg,jpeg,png,bmp|max:2048', 
        ]);
        $campaignId = \App::make('campaignId');
        $originalFilename = $request->input('originalFilename');
    
        $imageName = '';
    
        if ($image = $request->file('image')) {
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
    
            $image->storeAs('public/images', $imageName); 
        }
    
        ImageUpload::create([
            'image' => $imageName,
            'campaignId' => $campaignId,
            'storagelocation' => 'storage/images/' . $imageName,
            'alias' => $originalFilename,
        ]);
    
        return response()->json(['success' => true, 'message' => 'Image uploaded successfully!']);
    }
    
    public function getImagesByCampaignId($campaignId)
{
    $campaignId = \App::make('campaignId');
    $images = ImageUpload::where('campaignId', $campaignId )->get(['storagelocation', 'alias']);

    return response()->json($images);
}


}