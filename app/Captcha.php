<?php
namespace App;
use Illuminate\Database\Eloquent\Model;
use App\RequestLogger;
class Captcha extends Model{

    public static function isRobot($token,$action,$request=[]){
        $client = new \GuzzleHttp\Client();
        $response = $client->request('POST', 'https://www.google.com/recaptcha/api/siteverify',['form_params'=>[
            'secret'=>config('app.captchaKey'),
            'response'=>$token
        ]]);
        
        $response = json_decode($response->getBody());
     
        if(isset($response->success) && $response->success == true){
            if($response->action!=$action){
                //RequestLogger::email('Robot Detected',$token.' Robot Detected for action:'.$action);
                //return true;
            }
            if($response->score < 0.3){
               // RequestLogger::email('Robot Detected',$token.' Robot Detected with score:'.$response->score);
                return true;
            }
            return false;
        }
        \App\Log::record('Robot Detected',$token.' Robot Detected with failed response from Google:'.json_encode($response)."Request:".json_encode($request));
        return true;
    }

    public static function generateCode($action,$ip=""){
        $c              = new Captcha;
        $c->code        = substr(md5(microtime()).rand(1,12000000),0,100);
        $c->action      = $action;
        $c->ip          = $ip;
        $c->save();

        return $c->code;
    }

    public static function verifyCode($code,$action){
       
        $c  = Captcha::where('code',$code)->where('action',$action)->first();
        if(!$c){
            RequestLogger::email('Captcha Code failed','Captcha Code failed:'.$code."/Action:".$action);
            return false;
        }
      
        if( $c->created_at->diffInMinutes() > 120){
            //RequestLogger::email('Captcha Code failed timout','Captcha Code failed timeout:'.$code."/Action:".$action);
        
            return false;
        }
        //$c->delete();
        return true;
    }
}