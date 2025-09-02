<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPropertiesImagesController extends Controller
{

    public function destroy(string $id)
    {
        // dd($id);

    $image = PropertyImage::findOrFail($id);

    // Get the image path.
    $imagePath = $image->image_path;

    // Delete the database record.
    $image->delete();

    // Delete the physical file from storage.
    if (Storage::disk('public')->exists($imagePath)) {
        Storage::disk('public')->delete($imagePath);
    }

        
        return redirect()->back()->with('success','Image deleted successfully !');
    }
}
