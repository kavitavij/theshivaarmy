<?php

namespace App\Http\Controllers\AdminUpload;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrganizationDetail;

class OrganizationDetailController extends Controller
{
    public function show()
{
    $org = OrganizationDetail::latest()->first(); // Get the latest uploaded details
    return view('adminfronted.organization', compact('org'));
}


    public function create()
    {
         $orgs = OrganizationDetail::all();
        return view('adminupload.organization.create',compact('orgs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'contact_numbers' => 'required',
            'email' => 'required|email',
            'map_embed_url' => 'required'
        ]);

        OrganizationDetail::create($data);

        return redirect()->route('admin.organization.create')->with('success', 'Organization created.');
    }

    public function edit($id)
    {
        $org = OrganizationDetail::findOrFail($id);
        return view('adminupload.organization.edit', compact('org'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'contact_numbers' => 'required',
            'email' => 'required|email',
            'map_embed_url' => 'required'
        ]);

        $org = OrganizationDetail::findOrFail($id);
        $org->update($data);

        return redirect()->route('admin.organization.create')->with('success', 'Organization updated.');
    }

    public function destroy($id)
    {
        $org = OrganizationDetail::findOrFail($id);
        $org->delete();

        return redirect()->route('admin.organization.index')->with('success', 'Organization deleted.');
    }
}
