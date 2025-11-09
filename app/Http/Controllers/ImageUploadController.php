<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ImageUpload;
use App\Models\Campaign;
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
            'storagelocation' => '/images/' . $imageName,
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

public function getGridBg($campaignId)
{
    $campaignId = \App::make('campaignId');
    $gridBg = Campaign::where('id', $campaignId)->value('gridBg');
    $backgroundImage = null;
    if ($gridBg !== null) {
        $backgroundImage = asset("storage/images/" . $gridBg);
    }

    return response()->json([ 'gridBg' => $backgroundImage ]);
}

public function changeGridBackground(Request $request){
    $campaignId = \App::make('campaignId');
    $bgDir = $request->input('storagelocation');
    $bgDir = str_replace('/images/', '', $bgDir);
    Campaign::where('id', $campaignId)->update(['gridBg' => $bgDir]);

}

public function deleteImage(Request $request){
    $campaignId = \App::make('campaignId');
    $imageUrl = $request->input('imageUrl');

    ImageUpload::where('campaignId', $campaignId)
        ->where('image', $imageUrl)
        ->delete();

}

public function renameImage(Request $request){
    $campaignId = \App::make('campaignId');
    $imageUrl = $request->input('imageUrl');
    $newName = $request->input('newName');
    $imageUrl = basename($imageUrl);
    
    $image = ImageUpload::where('campaignId', $campaignId)
                        ->where('image', $imageUrl)
                        ->first();
    if ($image) {
        $image->alias = $newName;
        $image->save();

        
        return response()->json(['success' => true, 'message' => 'Image renamed successfully']);
    } else {
        return response()->json(['success' => false, 'message' => 'Image not found']);
    }

}

}