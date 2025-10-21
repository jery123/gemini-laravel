<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GeminiAPI\Client;
use GeminiAPI\Resources\ModelName;
use GeminiAPI\Resources\Parts\TextPart;

class GeminiController extends Controller
{
    //
    public function generate(Request $request){
        try {
            $valitator = \Validator::make($request->all(), [
                'prompt' => "required",
            ]);

            if($valitator->fails()){
                return response()->json(['status'=>false, 'message'=>$valitator->errors()]);
            }

            $apiKey = config('services.gemini.key');

            $client = new Client($apiKey);
            $response = $client->generativeModel(ModelName::GEMINI_1_5_FLASH)->generateContent(
                new TextPart($request->post('prompt')),
            );

            return response()->json(['status'=>true, 'message'=>"Votre appelle est ok !", 'data'=>$response->text()], 200);
        }catch(\Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
