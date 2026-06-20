<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AmenitiesCategories;
use App\Models\Apartment;
use App\Models\ApartmentGallery;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\DB;
class AppartmentController extends Controller
{
    public function index()
    {

        return view('backend.layouts.Appartment.index');
    }


    public function getData(Request $request)
    {
        $appartments = Apartment::orderBy('id', 'desc')->get();

        if($request->ajax()) {
            return datatables()->of($appartments)
                ->addIndexColumn()
                ->editColumn('created_at', function ($appartments) {
                    return $appartments->created_at->format('Y-m-d H:i:s');
                })
                ->addColumn('status', function ($appartments) {
                    $statusBadge = '';

                    if ($appartments->status === 'active') {
                        $statusBadge = '<span class="badge bg-success">Active</span>';
                    } elseif ($appartments->status === 'inactive') {
                        $statusBadge = '<span class="badge bg-secondary">Inactive</span>';
                    } elseif ($appartments->status === 'under_maintenance') {
                        $statusBadge = '<span class="badge bg-warning text-dark">Under Maintenance</span>';
                    }

                    return $statusBadge;
                })

                ->addColumn('address', function ($appartments) {
                    return $appartments->full_address;
                })
                ->addColumn('action', function($row) {
                    $viewUrl = route('appartment.show', $row->id);
                    $editUrl = route('appartment.edit', $row->id);

                    // View button
                    $btn = '<a href="' . $viewUrl . '" class="btn btn-sm btn-outline-info m-1" title="View">
                                <i class="bi bi-eye fs-5"></i>
                            </a>';

                    // Edit button
                    $btn .= '<a href="' . $editUrl . '" class="btn btn-sm btn-outline-primary m-1" title="Edit">
                                <i class="bi bi-pencil fs-5"></i>
                            </a>';

                    // Delete button
                    $btn .= '<button type="button" class="btn btn-sm btn-outline-danger btn-delete m-1" data-id="' . $row->id . '" title="Delete">
                                <i class="bi bi-trash fs-5"></i>
                            </button>';

                    // Status toggle button
                 $statusIcon = $row->status === 'active' ? 'bi-check-circle' : 'bi-dash-circle';
                        $statusClass = $row->status === 'active' ? ' btn-outline-success' : ' btn-outline-danger';

                        $btn .= '<button type="button" class="btn btn-sm btn-status' . $statusClass . ' btn-status m-1" data-id="' . $row->id . '" title="Toggle Status">
                                    <i class="bi ' . $statusIcon . ' fs-5"></i>
                                </button>';





                    return $btn;
                })
                    ->rawColumns(['action', 'status', 'address' ])

                ->make(true);
        }
    }


      public function add()
    {

        $categories=AmenitiesCategories::with('features')->where('status','active')->get();
        return view('backend.layouts.Appartment.add',compact('categories'));
    }



public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price_per_night' => 'required|numeric|min:0',
        'short_description' => 'required|string',
        'description' => 'required|string',
        'bedrooms' => 'required|integer|min:1',
        'bathrooms' => 'required|numeric|min:0',
        'square_feet' => 'required|integer|min:1',
        'status' => 'required|in:active,inactive,under_maintenance',
        'images' => 'required|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,avif,webp',

        'full_address' => 'required|string',
    ]);

    DB::beginTransaction();

    try {

        // CREATE APARTMENT
        $apartment = new Apartment();
        $apartment->name = $request->name;
        $apartment->short_description = $request->short_description;
        $apartment->description = $request->description;
        $apartment->price_per_night = $request->price_per_night;
        $apartment->max_guests = $request->max_guests;
        $apartment->bedrooms = $request->bedrooms;
        $apartment->bathrooms = $request->bathrooms;
        $apartment->square_feet = $request->square_feet;
        $apartment->min_stay = $request->min_stay;
        $apartment->status = $request->status;
        $apartment->is_featured = $request->input('is_featured', 'no_featured');
        $apartment->latitude = $request->latitude;
        $apartment->longitude = $request->longitude;
        $apartment->full_address = $request->full_address;
        $apartment->save();

        // UPLOAD IMAGES
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {

                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                $path = 'Appartment/Image/';

                $file->move(public_path($path), $filename);

                ApartmentGallery::create([
                    'apartment_id' => $apartment->id,
                    'image' => $path . $filename,
                ]);
            }
        }

        // INSERT AMENITIES
        if ($request->has('amenities')) {

            foreach ($request->amenities as $amenity_id) {

                $category_id = AmenitiesCategories::whereHas('features', function ($q) use ($amenity_id) {
                    $q->where('id', $amenity_id);
                })->value('id');

                $apartment->apartment_amenities()->create([
                    'amenity_id' => $amenity_id,
                    'apartment_id' => $apartment->id,
                    'amenities_category_id' => $category_id,
                ]);
            }
        }

        DB::commit();

        toastr()->success('Apartment created successfully.');
        return redirect()->back();

    } catch (\Exception $e) {

        DB::rollBack();

        toastr()->error('Error occurred: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }
}



public function edit($id)
{
    $apartment = Apartment::with('apartment_amenities','galleries')->findOrFail($id);
    $categories = AmenitiesCategories::with('features')->where('status', 'active')->get();

    return view('backend.layouts.Appartment.edit', compact('apartment', 'categories'));
}













public function toggleStatus($id)
{
    $apartment = Apartment::findOrFail($id);

    if ($apartment->status === 'active') {
        $apartment->status = 'inactive';
    } else {
        $apartment->status = 'active';
    }

    $apartment->save();

    return response()->json(['message' => 'Apartment status updated successfully.']);
}

public function destroy($id)
{
    $apartment = Apartment::findOrFail($id);

    $appartmentGalleries = ApartmentGallery::where('apartment_id', $apartment->id)->get();

    foreach ($appartmentGalleries as $gallery) {
        if (file_exists(public_path($gallery->image))) {
            unlink(public_path($gallery->image));
        }
    }

    // Delete the apartment
    $apartment->delete();

    return response()->json(['message' => 'Apartment deleted successfully.']);

}

public function deleteImage($id)
{
    $gallery = ApartmentGallery::findOrFail($id);

    // Delete the image file from storage
    if (file_exists(public_path($gallery->image))) {
        unlink(public_path($gallery->image));
    }

    // Delete the gallery record from database
    $gallery->delete();

    return response()->json(['message' => 'Image deleted successfully.']);
}


public function update(Request $request, $id)
{
     $request->validate([
        'name' => 'required|string|max:255',
        'price_per_night' => 'required|numeric|min:0',
        'short_description' => 'required|string',
        'description' => 'required|string',
        'bedrooms' => 'required|integer|min:1',
        'bathrooms' => 'required|numeric|min:0',
        'square_feet' => 'required|integer|min:1',
        'status' => 'required|in:active,inactive,under_maintenance',

        'full_address' => 'required|string',
    ]);

    try{


        DB::beginTransaction();
        $apartment = Apartment::findOrFail($id);
        $apartment->name = $request->name;
        $apartment->short_description = $request->short_description;
        $apartment->description = $request->description;
        $apartment->price_per_night = $request->price_per_night;
        $apartment->max_guests = $request->max_guests;
        $apartment->bedrooms = $request->bedrooms;
        $apartment->bathrooms = $request->bathrooms;
        $apartment->square_feet = $request->square_feet;
        $apartment->min_stay = $request->min_stay;
        $apartment->status = $request->status;
        $apartment->is_featured = $request->input('is_featured', 'no_featured');
        $apartment->latitude = $request->latitude;
        $apartment->longitude = $request->longitude;
        $apartment->full_address = $request->full_address;
        $apartment->save();
        if($apartment && $request->hasFile('images')){

            $deleteExistingImages = ApartmentGallery::where('apartment_id',$apartment->id)->get();
            foreach($deleteExistingImages as $existingImage){
                if(file_exists(public_path($existingImage->image))){
                    unlink(public_path($existingImage->image));
                }
            }
            ApartmentGallery::where('apartment_id',$apartment->id)->delete();


            foreach($request->file('images') as $file){



                $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();

                $path = 'Appartment/Image/';

                $file->move(public_path($path), $filename);

                ApartmentGallery::create([
                    'apartment_id' => $apartment->id,
                    'image' => $path.$filename,
                ]);
            }

        }

     if ($apartment) {

    // Remove old amenities if any
    $apartment->apartment_amenities()->delete();

    // Check if amenities are provided in the request
    if ($request->has('amenities')) {

        $amenityData = collect($request->amenities)->map(function($amenity_id) use ($apartment) {

            // Get the category ID for this amenity
            $category_id = AmenitiesCategories::whereHas('features', function($q) use ($amenity_id){
                $q->where('id', $amenity_id);
            })->value('id');

            return [
                'apartment_id' => $apartment->id,
                'amenity_id' => $amenity_id,
                'amenities_category_id' => $category_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        });

        // Bulk insert all amenities
        $apartment->apartment_amenities()->insert($amenityData->toArray());
    }
}

        DB::commit();

        toastr()->success('Apartment updated successfully.');
        return redirect()->back();





    }
    catch(\Exception $e){

        DB::rollBack();
        toastr()->error('Error occurred: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }

}


public function show($id)
{
    $apartment = Apartment::with('apartment_amenities','galleries','apartment_amenities.amenity')->findOrFail($id);
    $categories = AmenitiesCategories::with('features')->where('status', 'active')->get();

    return view('backend.layouts.Appartment.show', compact('apartment', 'categories'));

}
}
