<?php
namespace App\Http\Controllers;

use App\Models\Subscriber;

class SubscriberController extends Controller
{
    private const DIR = "admin.subscribers.";
    public function index()
    {
        //
        $subscribers = subscriber::paginate(config("pagination.count"));
        return view(self::DIR . "index", get_defined_vars());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(subscriber $subscriber)
    {
        //

        $subscriber->delete();
        return redirect()->route(self::DIR . "index")->with("status", __("keywords.deleted_successfully"));
    }
}
