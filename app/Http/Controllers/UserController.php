<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
  
class UserController extends Controller
{
    /**
     * Display form.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('form');
    }
        
    /**
     * Display a users via search term.
     *
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $users = [];
        $query = $request->get('query');
      
        if($query){
            $users = User::select("name", "id")
                        ->where('name', 'LIKE', '%'. $query. '%')
                        ->take(10)
                        ->get();
        }
       
        return response()->json($users);
    }
 
     /**
     * Get form data.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        dd($request->all());
 
    }
}