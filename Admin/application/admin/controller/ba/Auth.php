<?php

namespace app\admin\controller\ba;

use app\common\controller\Backend;
use think\Db;

/**
 * 
 *
 * @icon fa fa-circle-o
 */
class Auth extends Backend
{
    /**
     * Auth模型对象
     * @var \app\admin\model\ba\Auth
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\ba\Auth;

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
        $list = $this->model
            ->where($where)
            ->order($sort, $order)
            ->paginate($limit);
        $result = ['total' => $list->total(), 'rows' => $list->items(),'user' => $this->auth->username];
        return json($result);
    }


    /**
     * 添加
     *
     * @return string
     * @throws \think\Exception
     */
    public function add()
    {
        if (false === $this->request->isPost()) {
            return $this->view->fetch();
        }
        $code = $this->request->post('code');
        if (empty($code)) {
            $this->error(__('Parameter %s can not be empty', ''));
        }
        $auth = $this->model::where('code',$code)->find();
        if ($auth) {
            $this->error("安全码已存在");
        }
        
        $this->model->save([
            'creator'  =>  $this->auth->username,
            'code' =>  $code,
            'createtime' => time(),
        ]);
        $this->success();
    }

}
