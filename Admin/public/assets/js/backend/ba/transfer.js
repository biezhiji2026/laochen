define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'ba/transfer/index' + location.search,
                    add_url: 'ba/transfer/add',
                    edit_url: 'ba/transfer/edit',
                    del_url: 'ba/transfer/del',
                    multi_url: 'ba/transfer/multi',
                    import_url: 'ba/transfer/import',
                    table: 'ba_transfer',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                fixedColumns: true,
                fixedRightNumber: 1,
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        // {field: 'user_id', title: __('User_id'), operate: 'LIKE'},
                        {field: 'name', title: __('用户'), operate: 'LIKE'},
                        {field: 'asset', title: __('Asset'), operate: 'LIKE'},
                        {field: 'amount', title: __('Amount'), operate: 'LIKE'},
                        {field: 'repay', title: __('Repay'),table: table,events: Table.api.events.operate,
                            buttons: [
                                {
                                    name: 'ajax',
                                    text: __('偿还'),
                                    title: __('偿还'),
                                    classname: 'btn btn-xs btn-success btn-magic btn-ajax',
                                    url: 'ba/transfer/repay',
                                    confirm: '确定划转吗？',
                                    visible: function (row) {
                                        if (row.repay == 1) {
                                            return false;
                                        }
                                        return true;
                                    },
                                    success: function (data, ret) {
                                        return true;
                                    },
                                    error: function (data, ret) {
                                        Layer.alert(ret.msg);
                                        return false;
                                    }
                                }
                            ], formatter: Table.api.formatter.buttons
                        },
                        // {field: 'from_wallet', title: __('From_wallet'), operate: 'LIKE'},
                        // {field: 'to_wallet', title: __('To_wallet'), operate: 'LIKE'},
                        {field: 'note', title: __('Note'), operate: 'LIKE'},
                        {field: 'repaytime', title: __('Repaytime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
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
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});
