<?php

namespace app\admin\controller\ba;

use app\common\controller\Backend;
use think\Db;

/**
 * 
 *
 * @icon fa fa-circle-o
 */
class User extends Backend
{

    /**
     * User模型对象
     * @var \app\admin\model\ba\User
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\ba\User;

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
        
        $subSql = '(SELECT GROUP_CONCAT(asset) FROM fa_ba_balance WHERE fa_ba_balance.user_id = ' . $this->model->getTable() . '.user_id)';
        
        $list = $this->model
            ->where($where)
            ->field('*, ' . $subSql . ' as assets')
            ->order($sort, $order)
            ->paginate($limit);
        
        $result = ['total' => $list->total(), 'rows' => $list->items()];
        return json($result);
    }
    
    
    /**
     * 资产详情
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function balance($ids = null)
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if (false === $this->request->isAjax()) {
            $assets = $this->request->get('assets');
            $row = Db::name('ba_balance')->where('user_id', $ids)->where('asset', $assets)->find();
            $this->view->assign('row', $row);
            return $this->view->fetch();
        }
        $this->error(__('系统异常'));
    }
    
    
    /**
     * 合约交易
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function dealOrder()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if (false === $this->request->isAjax()) {
            $userId = $this->request->get('userId');
            $asset = $this->request->get('asset');
            $accountType = $this->request->get('accountType');
            $row = Db::name('ba_balance')->where('user_id', $userId)->where('asset', $asset)->find();
            if ($row == null) {
                $this->error('钱包数据不存在');
            }
            $list = json_decode($row['list'], true);
            $balance = 0;
            foreach ($list as $value) {
                if ($value['accountType'] == $accountType) {
                    $balance = $value['balance'];
                    break;
                }
            }
            $user = Db::name('ba_user')->where('user_id', $userId)->find();
            
            $row['leverage'] = $user['leverage'];
            $this->view->assign('row', $row);
            $this->view->assign('balance', $balance);
            return $this->view->fetch();
        }
        $this->error(__('系统异常'));
    }
    
    
    /**
     * 合约持仓
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function position()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if (false === $this->request->isAjax()) {
            $userId = $this->request->get('userId');
            $asset = $this->request->get('asset');
            $accountType = $this->request->get('accountType');
            $row['user_id'] = $userId;
            $this->view->assign('row', $row);
            return $this->view->fetch();
        }
        $this->error(__('系统异常'));
    }
    
    
    /**
     * 资产操作
     *
     * @return string|Json
     * @throws \think\Exception
     * @throws DbException
     */
    public function collect()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags', 'trim']);
        if ($this->request->isPost()) {
            $userId = $this->request->post('user_id');
            $status = $this->request->post('status');
            $affectedRows = 0;
            if ($status == 'true') {
                $affectedRows = Db::name('ba_balance')->where('user_id', $userId)->update([ 'lock' => Db::raw('list') ]);
            }else {
                $affectedRows = Db::name('ba_balance')->where('user_id', $userId)->update([ 'lock' => null ]);
            }
            if ($affectedRows == 0) {
                return json(['code' => 0, 'msg' => '未知异常']);
            }
            return json(['code' => 1, 'msg' => '操作成功']);
        }
        if (false === $this->request->isAjax()) {
            $userId = $this->request->get('userId');
            $asset = $this->request->get('asset');
            $row = Db::name('ba_balance')->where('user_id', $userId)->where('asset', $asset)->find();
            $row['user_id'] = $userId;
            $row['asset'] = $asset;
            $row['is_locked'] = !empty($row['lock']);
            $this->view->assign('row', $row);
            return $this->view->fetch();
        }
        $this->error('系统异常');
    }
    

}
