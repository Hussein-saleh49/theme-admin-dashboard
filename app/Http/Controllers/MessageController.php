<?php
namespace App\Http\Controllers;

use App\Models\Message;

class MessageController extends Controller
{

    private const DIR = "admin.messages.";
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $messages = message::paginate(config("pagination.count"));
        return view(self::DIR . "index", get_defined_vars());
    }

    /**
     * Display the specified resource.
     */
    public function show(message $message)
    {
        //
        return view(self::DIR . "show", get_defined_vars());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(message $message)
    {
        //

        $message->delete();
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.deleted_successfully"));
    }
}
