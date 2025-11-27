<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreTestmonialRequest;
use App\Http\Requests\UpdateTestmonialRequest;
use App\Models\Testmonial;
use Illuminate\Support\Facades\Storage;

class TestmonialController extends Controller
{
    private const DIR = "admin.testmonials.";
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $testmonials = Testmonial::paginate(config("pagination.count"));
        return view(self::DIR . "index", get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view(self::DIR . "create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoretestmonialRequest $request)
    {
        //

        $data          = $request->validated();
        $image      = $request->file("image");
        $image_name = time() . "-" . $image->getClientOriginalName();
        $image->storeAs("testmonials", $image_name, "public");
        $data["image"] = $image_name;
       
        Testmonial::create($data);
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.created_successfully"));
    }

    /**
     * Display the specified resource.
     */
    public function show(Testmonial $testmonial)
    {
        //
        return view(self::DIR . "show", get_defined_vars());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testmonial $testmonial)
    {
        //
        return view(self::DIR . "edit", get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatetestmonialRequest $request, Testmonial $testmonial)
    {
        //
        $data = $request->validated();
        if($request->hasFile("image")){
            Storage::Disk("public")->delete("testmonials/".$testmonial->image);
            $image      = $request->file("image");
           $image_name = time() . "-" . $image->getClientOriginalName();
           $image->storeAs("testmonials", $image_name, "public");
           $data["image"] = $image_name;
        }
        $testmonial->update($data);
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.updated_successfully"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testmonial $testmonial)
    {
        //
        if(!empty($testmonial->image)&& Storage::disk('public')->exists("testmonials/" . $testmonial->image)){
            Storage::Disk("public")->delete("testmonials/".$testmonial->image);
        }
        $testmonial->delete();
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.deleted_successfully"));
    }

}
