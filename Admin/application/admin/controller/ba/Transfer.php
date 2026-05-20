<?php

namespace app\admin\controller\ba;

use app\common\controller\Backend;

/**
 * 
 *
 * @icon fa fa-circle-o
 */
class Transfer extends Backend
{

    /**
     * Transfer模型对象
     * @var \app\admin\model\ba\Transfer
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\ba\Transfer;

    }


    /**
     * 查看
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function index()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if (false === $this->request->isAjax()) {
            return $this->view->fetch();
        }
        //如果发送的来源是 Selectpage，则转发到 Selectpage
        if ($this->request->request('keyField')) {
            return $this->selectpage();
        }
        [$where, $sort, $order, $offset, $limit] = $this->buildparams();
        
        $subSql = '(SELECT GROUP_CONCAT(name) FROM fa_ba_user WHERE fa_ba_user.user_id = ' . $this->model->getTable() . '.user_id)';
        
        $list = $this->model
            ->where($where)
            ->field('*, ' . $subSql . ' as name')
            ->order($sort, $order)
            ->paginate($limit);
        
        $result = ['total' => $list->total(), 'rows' => $list->items()];
        return json($result);
    }
    
    
    /**
     * 偿还
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function repay($ids = null)
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if (false === $this->request->isAjax()) {
            $this->error(__('系统异常'));
        }
        $url = 'https://www.biancee.com/api/wallet/repaytransfer';
        $data = ['ids' => $ids];
        
        // 1. 初始化
        $ch = curl_init($url);
        
        // 2. 设置选项
        curl_setopt($ch, CURLOPT_POST, 1); // 发送 POST 请求
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // 获取返回值，而不是直接打印
        
        // 忽略 SSL 证书验证 (本地调试用，生产环境建议删掉这两行)
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        // 3. 执行并获取响应
        $response = json_decode(curl_exec($ch), true);
        
        // 4. 检查错误
        if (curl_errno($ch)) {
            $this->error(curl_error($ch));
        }
        
        // 5. 关闭
        curl_close($ch);
        
        // 1. 检查解析是否成功
        if ($response === null) {
            $this->error(__('系统异常'));
        }
        if ($response['code'] == 1) {
            $this->success();
        }
        $this->error($response['msg']);
    }
}
