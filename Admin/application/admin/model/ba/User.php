<?php

namespace app\admin\model\ba;

use think\Model;


class User extends Model
{

    

    

    // 表名
    protected $name = 'ba_user';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = false;
    protected $deleteTime = false;

    // 追加属性
    protected $append = [
        'logintime_text'
    ];
    

    



    public function getLogintimeTextAttr($value, $data)
    {
        $value = $value ?: ($data['logintime'] ?? '');
        return is_numeric($value) ? date("Y-m-d H:i:s", $value) : $value;
    }

    protected function setLogintimeAttr($value)
    {
        return $value === '' ? null : ($value && !is_numeric($value) ? strtotime($value) : $value);
    }


}
