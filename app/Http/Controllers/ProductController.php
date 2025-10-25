<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\User;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    protected $user;
 

    public function __construct()
    {
        $this->user = JWTAuth::parseToken()->authenticate();
    }

    /**
     * Display a listing of the resource
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Product::get();
    }

    /**
     * Store a newly created resource in storage
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate data
        $data = $request->only('user_id', 'name', 'price');
        $validator = Validator::make($data, [
            'user_id' => 'required|integer',
            'name' => 'required|string',
            'price' => 'required|string',
        ]);

        // Send failed response if request is not valid
        if ($validator->fails()) {
            return response()->json(['error' => $validator->messages()], 200);
        }

        // Checked for duplicate row in database
        $duplicateProdcut = Product::where('user_id', $request->user_id)
            ->where('name', $request->name)
            ->where('price', $request->price)
            ->first()
        ;

        if ($duplicateProdcut) {
            // The user cannot buy his product
            return response()->json([
                'success' => false,
                'message' => 'Sorry, this data already exist.'
            ], 400);
        }


        // Request is valid, create new product
        $product = Product::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'price' => $request->price,
        ]);

        // Product created, return success response
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], Response::HTTP_OK);
    }

    /**
     * Display the specified resource
     *
     * @param  \Illuminate\Http\Reques $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $product = Product::find($id);
    
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, product not found.'
            ], 400);
        }
    
        return $product;
    }
}