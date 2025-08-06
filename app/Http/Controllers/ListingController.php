<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    // Show all listings
    public function index(Request $request){

        return view('listings.index',[
            'listings' => Listing::latest()->filter(request(['tag', 'search']))->get() //can create pagination by just using 'paginate(2)' or 'SimplePaginate()' instead of 'get()'
        ]);

    }
    
    
    //Show single listing
    public function show(Listing $listing){
        return view('listing.show', [
            'listing' => $listing
        ]);
        
    }

    // Show Create Form
    public function create(){
        return view('listings.create');
    }

    //Store Listing Data
    public function store(Request $request){
        $formFields = $request->validate([
            'title' => 'required',
            'company' => ['required', Rule::unique('listings','company')],
            'location' => 'required',
            'website' => 'required',
            'email' => ['required', 'email'],
            'tags' => 'required',
            'description' => 'required'
        ]);

        if($request->hasFile('logo')){
            $formFields['logo'] = $request->file('logo')->store('logo', 'public');
        }
        $formFields['user_id'] = auth()->id();

        Listing::create($formFields);
        return redirect('/')->with('message', 'Listing created succesfully!');
    }

    // Show Edit Form
    public function edit(Listing$listing){
       return view('listings.edit', ['listing' => $listing]); 
    }

        //Update Listing Data
        public function updatestore(Request $request, Listing $listing){

            //Make sure logged in user is owner
            if($listing->user_id != auth()->id()){
                abort(403, 'Unauthorized Action');
            }
            $formFields = $request->validate([
                'title' => 'required',
                'company' => ['required'],
                'location' => 'required',
                'website' => 'required',
                'email' => ['required', 'email'],
                'tags' => 'required',
                'description' => 'required'
            ]);
    
            if($request->hasFile('logo')){
                $formFields['logo'] = $request->file('logo')->store('logo', 'public');
            }
    
            $listing->updatestore($formFields);
            return back()->with('message', 'Listing updated succesfully!');
        }

        // Delete Listing
        public function destroy(Listing $listing) {

           //Make sure logged in user is owner
         if($listing->user_id != auth()->id()){
           abort(403, 'Unauthorized Action');
            }

            $listing->delete();
            return redirect('/')->with('message', 'Listing deleted successfully');
            
        }

        // Manage Listings
        public function manage(){
            return view('listings.manage', ['listings'=>auth()->user()->listings->get()]);
        }
}
