<?php
namespace App\Traits;
trait ApiResponse {
    public function buildResponse($status, $message, $data=null,$errors=null,$httpCode=200,$meta=null){
        $response=['status'=>$status,'message'=>$message];
        if($data) {
            $response['data']=$data;
        }
        if($errors) {
            $response['errors']=$errors;
        }
        if($meta) {
            $response['meta']=$meta;
        }
        return response()->json($response,$httpCode);
    }
    public function success($message="Success",$data=null,$httpCode=200,$meta=null){
        return $this->buildResponse(
            'success',
            $message,
            $data,
            null,
            $httpCode,
            $meta
        );
    }
    public function error($message="Error",$errors=null,$httpCode=400,$meta=null){
        return $this->buildResponse(
            'error',
            $message,
            null,
            $errors,
            $httpCode,
            $meta
        );
    }
}
