<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FutsalVenue;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VenueController extends Controller
{
    /**
     * List all venues and fields
     */
    public function index()
    {
        $venues = FutsalVenue::with('fields')->get();
        return view('admin.venues.index', compact('venues'));
    }

    /**
     * Edit venue details
     */
    public function editVenue($id)
    {
        $venue = FutsalVenue::findOrFail($id);
        return view('admin.venues.edit', compact('venue'));
    }

    /**
     * Update venue details
     */
    public function updateVenue(Request $request, $id)
    {
        $venue = FutsalVenue::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'whatsapp_admin' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'address', 'whatsapp_admin']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($venue->image_path && File::exists(public_path($venue->image_path))) {
                File::delete(public_path($venue->image_path));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            
            // Ensure directory exists
            if (!File::isDirectory(public_path('uploads/venues'))) {
                File::makeDirectory(public_path('uploads/venues'), 0777, true, true);
            }
            
            $image->move(public_path('uploads/venues'), $filename);
            $data['image_path'] = 'uploads/venues/' . $filename;
        }

        $venue->update($data);

        return redirect()->route('admin.venues')->with('success', 'Detail tempat futsal berhasil diperbarui.');
    }

    /**
     * Create new field form
     */
    public function createField()
    {
        $venues = FutsalVenue::all();
        return view('admin.fields.create', compact('venues'));
    }

    /**
     * Store new field
     */
    public function storeField(Request $request)
    {
        $request->validate([
            'futsal_venue_id' => 'required|exists:futsal_venues,id',
            'name' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        Field::create($request->all());

        return redirect()->route('admin.venues')->with('success', 'Lapangan baru berhasil ditambahkan.');
    }

    /**
     * Edit field form
     */
    public function editField($id)
    {
        $field = Field::findOrFail($id);
        $venues = FutsalVenue::all();
        return view('admin.fields.edit', compact('field', 'venues'));
    }

    /**
     * Update field details
     */
    public function updateField(Request $request, $id)
    {
        $field = Field::findOrFail($id);

        $request->validate([
            'futsal_venue_id' => 'required|exists:futsal_venues,id',
            'name' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $field->update($request->all());

        return redirect()->route('admin.venues')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    /**
     * Delete a field
     */
    public function deleteField($id)
    {
        $field = Field::findOrFail($id);
        $field->delete();

        return redirect()->route('admin.venues')->with('success', 'Lapangan berhasil dihapus.');
    }
}
