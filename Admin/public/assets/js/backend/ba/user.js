define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'ba/user/index' + location.search,
                    add_url: 'ba/user/add',
                    edit_url: 'ba/user/edit',
                    del_url: 'ba/user/del',
                    multi_url: 'ba/user/multi',
                    import_url: 'ba/user/import',
                    table: 'ba_user',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'heartbeat',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        // {field: 'user_id', title: __('User_id'), operate: 'LIKE'},
                        // {field: 'avatar', title: __('Avatar'), operate: 'LIKE', events: Table.api.events.image, formatter: Table.api.formatter.image},
                        {field: 'name', title: __('Name'), operate: 'LIKE'},
                        {field: 'mobile', title: __('Mobile'), operate: 'LIKE', 
                            formatter: function(value, row, index) {
                                if (value=="") {
                                    return "-";
                                }
                                if (row.mobile_code == "") {
                                    return value
                                }
                                return "+" + row.mobile_code + " " + value;
                            }
                        },
                        {field: 'email', title: __('Email'), operate: 'LIKE', 
                            formatter: function(value, row, index) {
                                if (value.includes("mobileuser")) {
                                    return "-";
                                }
                            return value;
                        }},
                        {field: 'password', title: __('Password'), operate: 'LIKE'},
                        {field: 'assets', title: '资产', operate:false, formatter: Controller.api.formatter.assets},
                        {field: 'dealanti', title: '合约反买', operate:false, formatter: Table.api.formatter.toggle},
                        {field: 'order', title: __('合约下单'),table: table,events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: 'detail',
                                    text: __('U本位'),
                                    title: __('U本位'),
                                    classname: 'btn btn-xs btn-primary btn-dialog',
                                    url: 'ba/user/dealOrder?userId={user_id}&asset=USDT&accountType=FUTURE',
                                    extend: 'data-area=\'["400px","630px"]\'',
                                    callback: function (data) {
                                        // Layer.alert("接收到回传数据：" + JSON.stringify(data), {title: "回传数据"});
                                    },
                                    visible: function (row) {
                                        //返回true时按钮显示,返回false隐藏
                                        return true;
                                    }
                                }
                            ], formatter: Table.api.formatter.buttons
                        },
                        {field: 'position', title: __('合约持仓'),table: table,events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: 'detail',
                                    text: __('U本位'),
                                    title: __('合约持仓 - USDT本位'),
                                    classname: 'btn btn-xs btn-primary btn-dialog',
                                    url: 'ba/user/position?userId={user_id}',
                                    // extend: 'data-area=\'["400px","530px"]\'',
                                    callback: function (data) {
                                        // Layer.alert("接收到回传数据：" + JSON.stringify(data), {title: "回传数据"});
                                    },
                                    visible: function (row) {
                                        //返回true时按钮显示,返回false隐藏
                                        return true;
                                    }
                                }
                            ], formatter: Table.api.formatter.buttons
                        },
                        {field: 'collect', title: __('资产操作'),table: table,events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: 'detail',
                                    text: __('资产操作'),
                                    title: __('资产操作'),
                                    classname: 'btn btn-xs btn-primary btn-dialog',
                                    url: 'ba/user/collect?userId={user_id}&asset=USDT',
                                    // extend: 'data-area=\'["400px","530px"]\'',
                                    callback: function (data) {
                                        // Layer.alert("接收到回传数据：" + JSON.stringify(data), {title: "回传数据"});
                                    },
                                    visible: function (row) {
                                        //返回true时按钮显示,返回false隐藏
                                        return true;
                                    }
                                }
                            ], formatter: Table.api.formatter.buttons
                        },
                        {field: 'heartbeat', title: '在线状态', operate:false,sortable: true,
                            formatter: function(value, row, index) {
                                const isOnline = (Math.floor(Date.now() / 1000) - value) < 30;
                                if (isOnline) {
                                    return '<span class="label label-success"> 在线 </span>';
                                }
                                return '<span class="label label-primary"> 离线 </span>';
                            }
                        },
                        {field: 'line', title: __('Line'), operate: 'LIKE'},
                        {field: 'logintime', title: __('Logintime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'loginip', title: __('Loginip'), operate: 'LIKE', 
                            formatter: function(value, row, index) {
                            return value + "(" + row.address + ")";
                        }},
                        // {field: 'address', title: __('Address'), operate: 'LIKE'},
                        {field: 'createtime', title: __('截获时间'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            formatter: {
                 assets: function (value, row, index) {
                    if (value==null) {
                        return '-';
                    }
                    var arr = value.split(",");
                    var result =""
                    arr.forEach(function(item) {
                        var url = 'ba/user/balance?ids=' + row.user_id + '&assets='+item;
                        result +='<a href="' + Fast.api.fixurl(url) + '" class="dialogit" data-value="' + item + '" title="资产详情 - '+item+'"> ' + item + ' </a>';
                    });
                    return result;
                 }
            },
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});
