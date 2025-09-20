<?php

namespace App\Http\Resources;

use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;
use Brian2694\Toastr\Facades\Toastr;
use App\Model\BusinessSetting;
use Illuminate\Support\Facades\Storage;
use Gate;
use App\Model\Currency;
use App\CentralLogics\Helpers;
use Symfony\Component\HttpFoundation\Response;
class Core
{

    private $globalSettings;
    private $toastr;


    public function __construct(BusinessSetting $globalSettings, Toastr $toastr)
    {
        $this->globalSettings = $globalSettings;
        $this->toastr = $toastr;
    }

    public function newCaptcha($tmp)
    {
        $phrase = new PhraseBuilder;
        $code = $phrase->build(4);
        $builder = new CaptchaBuilder($code, $phrase);
        $builder->setBackgroundColor(220, 210, 230);
        $builder->setMaxAngle(25);
        $builder->setMaxBehindLines(0);
        $builder->setMaxFrontLines(0);
        $builder->build($width = 100, $height = 40, $font = null);
        $phrase = $builder->getPhrase();

        if (session()->has('default_captcha_code')) {
            session()->forget('default_captcha_code');
        }
        session()->put('default_captcha_code', $phrase);
        header("Cache-Control: no-cache, must-revalidate");
        header("Content-Type:image/jpeg");
        $builder->output();
    }

    public function toastr($message='try again', $type = "success",$route=null){
        Toastr::$type($message);
        if($route){
            return redirect()->route($route);
        }else{
        return back();
        }
    }
    public function changeStatus($model,$column='status',$id,$status)
    {
        $changestatus=$model->find($id);
        $changestatus->$column= $status;
        if($changestatus->save()){
            return true;
        }else{
            return false;
        }

    }    
    public function message($status, $message, $statuscode = 200)
    {
        return response()->json(['status' => $status, 'message' => $message], $statuscode);
    }
    public function imageStatus($filePath, $imageFile)
    {
        return Storage::disk('s3')->put($filePath . '.' . pathinfo($imageFile, PATHINFO_EXTENSION), $imageFile);
    }
    public function search($values,$table, $columns)
    {
        $query_param = [];
        if ($values->has('search')) {
            $key = explode(' ', $values['search']);
            $result = $table->where(function ($q) use ($key, $columns) {
                foreach ($key as $value) {
                    foreach ($columns as $col) {
                        $q->orWhere($col, 'like', "%{$value}%");
                    }
                }
            });
            $query_param = ['search' => $values['search']];
        } else {
            $result = $table;
        }
        $result = $result->orderBy('id', 'desc')->paginate($this->getPagination())->appends($query_param);
        return $result;
    }

    function translate($key)
    {
        $local = session()->has('local') ? session('local') : 'en';
        app()->setLocale($local);

        $lang_array = include(base_path('resources/lang/' . $local . '/messages.php'));
        $processed_key = ucfirst(str_replace('_', ' ', $this->remove_invalid_charcaters($key)));

        if (!array_key_exists($key, $lang_array)) {
            $lang_array[$key] = $processed_key;
            $str = "<?php return " . var_export($lang_array, true) . ";";
            file_put_contents(base_path('resources/lang/' . $local . '/messages.php'), $str);
            $result = $processed_key;
        } else {
            $result = __('messages.' . $key);
        }
        return $result;
    }

    public function getPagination()
    {
        $pagination_limit = $this->globalSettings->where('key', 'pagination_limit')->first();
        return $pagination_limit->value;
    }

    public function pagination_limit()
    {
        $pagination_limit = $this->globalSettings->where('key', 'pagination_limit')->first();
        return $pagination_limit->value;
    }

    public function remove_invalid_charcaters($str)
    {
        return str_ireplace(['\'', '"', ',', ';', '<', '>', '?'], ' ', $str);
    }

    public function global_gate($permission)
    {
        abort_if(Gate::denies($permission), Response::HTTP_FORBIDDEN, 'Forbidden');
    }
    public static function currency_symbol()
    {
        $currency_symbol = Currency::where(['currency_code' => Helpers::currency_code()])->first()->currency_symbol;
        return $currency_symbol;
    }
}
