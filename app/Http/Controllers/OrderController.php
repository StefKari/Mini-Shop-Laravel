<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    protected $user;
 
    public function __construct()
    {
        $this->user = JWTAuth::parseToken()->authenticate();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Order::get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate data
        $data = $request->only('user_id', 'product_id');
        $validator = Validator::make($data, [
            'user_id' => 'required|integer',
            'product_id' => 'required|integer',
        ]);

        // Send failed response if request is not valid
        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 200);
        }

        // The user cannot buy his product
        $checkId = Product::where('user_id', $request->user_id)
            ->where('id', $request->product_id)
            ->first();

        if ($checkId) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, the user cannot buy his product.'
            ], 400);
        }    

        // Request is valid, create new Order
        $order = Order::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
        ]);

        // Order created, return success response
        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => $order
        ], Response::HTTP_OK);
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Reques $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = Order::find($id);
    
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, Order not found.'
            ], 400);
        }
    
        return $order;
    }
}
