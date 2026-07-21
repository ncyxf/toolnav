/**
 * ToolNav - Admin Panel JavaScript
 */
(function() {
    'use strict';

    // ==================== 工具函数 ====================
    function api(action, data, method) {
        method = method || 'POST';
        var url = 'api.php?action=' + action;

        if (method === 'GET') {
            if (data) {
                url += '&' + new URLSearchParams(data).toString();
            }
            return fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function(r) { return r.json(); });
        }

        var body;
        if (data instanceof FormData) {
            body = data;
        } else {
            body = new URLSearchParams();
            Object.keys(data).forEach(function(k) {
                var v = data[k];
                if (Array.isArray(v)) {
                    v.forEach(function(item) { body.append(k + '[]', item); });
                } else {
                    body.append(k, v);
                }
            });
        }

        return fetch(url, {
            method: 'POST',
            body: body,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) { return r.json(); });
    }

    function toast(msg, type) {
        type = type || 'success';
        var container = document.getElementById('toastContainer');
        var el = document.createElement('div');
        el.className = 'toast toast-' + type;
        var icon = type === 'success' ? 'ri-check-line' : type === 'error' ? 'ri-close-line' : 'ri-information-line';
        el.innerHTML = '<i class="' + icon + '"></i> ' + msg;
        container.appendChild(el);
        setTimeout(function() {
            el.style.opacity = '0';
            el.style.transform = 'translateX(100%)';
            setTimeout(function() { el.remove(); }, 300);
        }, 3000);
    }

    function $(sel, ctx) { return (ctx || document).querySelector(sel); }
    function val(id) { return document.getElementById(id) ? document.getElementById(id).value : ''; }

    // ==================== 站点管理 ====================
    window.showSiteForm = function(site) {
        var form = $('#siteForm');
        form.style.display = 'block';
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });

        if (site) {
            $('#siteFormTitle').textContent = '编辑站点';
            $('#siteId').value = site.id;
            $('#siteTitle').value = site.title || '';
            $('#siteUrl').value = site.url || '';
            $('#siteDesc').value = site.description || '';
            $('#siteCat').value = site.category_id || '';
            $('#siteIcon').value = site.icon || '';
            $('#siteIsTop').checked = !!site.is_top;
            $('#siteSort').value = site.sort || 0;
        } else {
            $('#siteFormTitle').textContent = '添加站点';
            $('#siteId').value = '';
            $('#siteTitle').value = '';
            $('#siteUrl').value = '';
            $('#siteDesc').value = '';
            $('#siteIcon').value = '';
            $('#siteIsTop').checked = false;
            $('#siteSort').value = '0';
        }
    };

    window.hideSiteForm = function() {
        $('#siteForm').style.display = 'none';
    };

    window.saveSite = function() {
        var id = val('siteId');
        var title = val('siteTitle').trim();
        var url = val('siteUrl').trim();

        if (!title || !url) {
            toast('请填写站点名称和网址', 'error');
            return;
        }

        var data = {
            title: title,
            url: url,
            description: val('siteDesc').trim(),
            category_id: val('siteCat'),
            icon: val('siteIcon').trim(),
            is_top: $('#siteIsTop').checked ? 1 : 0,
            sort: parseInt(val('siteSort')) || 0
        };

        if (id) data.id = id;

        api('site_save', data).then(function(res) {
            if (res.success) {
                toast(id ? '站点已更新' : '站点已添加');
                setTimeout(function() { location.reload(); }, 500);
            } else {
                toast(res.error || '操作失败', 'error');
            }
        }).catch(function() {
            toast('网络错误', 'error');
        });
    };

    window.editSite = function(id) {
        var site = NAV_SITES.find(function(s) { return s.id === id; });
        if (site) showSiteForm(site);
    };

    window.deleteSite = function(id) {
        if (!confirm('确定要删除该站点吗？此操作不可恢复。')) return;

        api('site_delete', { id: id }).then(function(res) {
            if (res.success) {
                toast('站点已删除');
                setTimeout(function() { location.reload(); }, 500);
            } else {
                toast(res.error || '删除失败', 'error');
            }
        }).catch(function() {
            toast('网络错误', 'error');
        });
    };

    // ==================== 分类管理 ====================
    window.showCatForm = function(cat) {
        var form = $('#catForm');
        form.style.display = 'block';
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });

        if (cat) {
            $('#catFormTitle').textContent = '编辑分类';
            $('#catId').value = cat.id;
            $('#catName').value = cat.name || '';
            $('#catSlug').value = cat.id || '';
            $('#catSlug').disabled = true;
            $('#catIcon').value = cat.icon || 'ri-folder-line';
            $('#catSort').value = cat.sort || 0;
        } else {
            $('#catFormTitle').textContent = '添加分类';
            $('#catId').value = '';
            $('#catName').value = '';
            $('#catSlug').value = '';
            $('#catSlug').disabled = false;
            $('#catIcon').value = 'ri-folder-line';
            $('#catSort').value = '0';
        }
    };

    window.hideCatForm = function() {
        $('#catForm').style.display = 'none';
    };

    window.saveCat = function() {
        var id = val('catId');
        var name = val('catName').trim();

        if (!name) {
            toast('请填写分类名称', 'error');
            return;
        }

        var data = {
            name: name,
            icon: val('catIcon').trim() || 'ri-folder-line',
            sort: parseInt(val('catSort')) || 0
        };

        if (id) {
            data.id = id;
        } else {
            var slug = val('catSlug').trim();
            if (!slug) {
                slug = 'cat-' + Date.now().toString(36);
            }
            data.slug = slug;
        }

        api('cat_save', data).then(function(res) {
            if (res.success) {
                toast(id ? '分类已更新' : '分类已添加');
                setTimeout(function() { location.reload(); }, 500);
            } else {
                toast(res.error || '操作失败', 'error');
            }
        }).catch(function() {
            toast('网络错误', 'error');
        });
    };

    window.editCat = function(id) {
        var cat = NAV_CATEGORIES.find(function(c) { return c.id === id; });
        if (cat) showCatForm(cat);
    };

    window.deleteCat = function(id) {
        var count = NAV_SITES.filter(function(s) { return s.category_id === id; }).length;
        var msg = '确定要删除该分类吗？';
        if (count > 0) {
            msg += '\n\n注意：该分类下还有 ' + count + ' 个站点，删除后这些站点将变为未分类。';
        }
        if (!confirm(msg)) return;

        api('cat_delete', { id: id }).then(function(res) {
            if (res.success) {
                toast('分类已删除');
                setTimeout(function() { location.reload(); }, 500);
            } else {
                toast(res.error || '删除失败', 'error');
            }
        }).catch(function() {
            toast('网络错误', 'error');
        });
    };

    // ==================== 站点：批量操作 ====================
    (function() {
        var selectAll = document.getElementById('siteSelectAll');
        var cbs = document.querySelectorAll('.site-cb');
        var countEl = document.getElementById('siteSelectedCount');

        function getSelectedIds() {
            var ids = [];
            cbs.forEach(function(cb) { if (cb.checked) ids.push(cb.value); });
            return ids;
        }

        function updateCount() {
            var n = getSelectedIds().length;
            if (countEl) countEl.textContent = n;
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                cbs.forEach(function(cb) { cb.checked = selectAll.checked; });
                updateCount();
            });
        }

        cbs.forEach(function(cb) {
            cb.addEventListener('change', function() {
                // 更新全选状态
                var allChecked = Array.from(cbs).every(function(c) { return c.checked; });
                if (selectAll) selectAll.checked = allChecked;
                updateCount();
            });
        });

        window.batchSiteAction = function(action) {
            var ids = getSelectedIds();
            if (ids.length === 0) { toast('请先勾选要操作的站点', 'error'); return; }

            var labels = { hide: '隐藏', show: '显示', delete: '删除' };
            if (action === 'delete') {
                if (!confirm('确定要删除选中的 ' + ids.length + ' 个站点吗？此操作不可恢复。')) return;
            }

            api('site_batch', { ids: ids, batch_action: action }).then(function(res) {
                if (res.success) {
                    toast('已' + (labels[action] || action) + ' ' + ids.length + ' 个站点');
                    setTimeout(function() { location.reload(); }, 500);
                } else {
                    toast(res.error || '操作失败', 'error');
                }
            });
        };

        window.toggleSiteHidden = function(id, hide) {
            api('site_toggle_hidden', { id: id, hide: hide }).then(function(res) {
                if (res.success) {
                    toast(hide ? '已隐藏' : '已显示');
                    setTimeout(function() { location.reload(); }, 300);
                } else {
                    toast(res.error || '操作失败', 'error');
                }
            });
        };
    })();

    // ==================== 分类：批量操作 ====================
    (function() {
        var selectAll = document.getElementById('catSelectAll');
        var cbs = document.querySelectorAll('.cat-cb');
        var countEl = document.getElementById('catSelectedCount');

        function getSelectedIds() {
            var ids = [];
            cbs.forEach(function(cb) { if (cb.checked) ids.push(cb.value); });
            return ids;
        }

        function updateCount() {
            var n = getSelectedIds().length;
            if (countEl) countEl.textContent = n;
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                cbs.forEach(function(cb) { cb.checked = selectAll.checked; });
                updateCount();
            });
        }

        cbs.forEach(function(cb) {
            cb.addEventListener('change', function() {
                var allChecked = Array.from(cbs).every(function(c) { return c.checked; });
                if (selectAll) selectAll.checked = allChecked;
                updateCount();
            });
        });

        window.batchCatAction = function(action) {
            var ids = getSelectedIds();
            if (ids.length === 0) { toast('请先勾选要操作的分类', 'error'); return; }

            var labels = { hide: '隐藏', show: '显示', delete: '删除' };
            if (action === 'delete') {
                if (!confirm('确定要删除选中的 ' + ids.length + ' 个分类吗？分类下的站点将变为未分类。')) return;
            }

            api('cat_batch', { ids: ids, batch_action: action }).then(function(res) {
                if (res.success) {
                    toast('已' + (labels[action] || action) + ' ' + ids.length + ' 个分类');
                    setTimeout(function() { location.reload(); }, 500);
                } else {
                    toast(res.error || '操作失败', 'error');
                }
            });
        };

        window.toggleCatHidden = function(id, hide) {
            api('cat_toggle_hidden', { id: id, hide: hide }).then(function(res) {
                if (res.success) {
                    toast(hide ? '已隐藏' : '已显示');
                    setTimeout(function() { location.reload(); }, 300);
                } else {
                    toast(res.error || '操作失败', 'error');
                }
            });
        };
    })();

    // ==================== 设置保存 ====================
    var settingsForm = document.getElementById('settingsForm');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var fd = new FormData(settingsForm);
            var data = {};
            fd.forEach(function(v, k) {
                // Skip file inputs - we handle them separately
                if (v instanceof File) return;
                data[k] = v;
            });

            // 密码验证
            if (data.new_password && data.new_password !== data.new_password2) {
                toast('两次输入的密码不一致', 'error');
                return;
            }

            // Read file inputs as base64
            var fileInputs = settingsForm.querySelectorAll('input[type="file"]');
            var filePromises = [];
            fileInputs.forEach(function(input) {
                if (input.files && input.files[0]) {
                    var p = new Promise(function(resolve) {
                        var reader = new FileReader();
                        reader.onload = function(ev) {
                            data[input.name + '_b64'] = ev.target.result;
                            resolve();
                        };
                        reader.readAsDataURL(input.files[0]);
                    });
                    filePromises.push(p);
                }
            });

            Promise.all(filePromises).then(function() {
                return api('settings_save', data);
            }).then(function(res) {
                if (res.success) {
                    toast('设置已保存');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    toast(res.error || '保存失败', 'error');
                }
            }).catch(function() {
                toast('网络错误', 'error');
            });
        });
    }

    // ==================== 导入 ====================
    var importForm = document.getElementById('importForm');
    if (importForm) {
        importForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var fileInput = importForm.querySelector('input[type="file"]');
            if (!fileInput.files.length) {
                toast('请选择文件', 'error');
                return;
            }

            var fd = new FormData();
            fd.append('file', fileInput.files[0]);
            fd.append('merge', importForm.querySelector('input[name="merge"]').checked ? '1' : '0');

            api('import', fd).then(function(res) {
                if (res.success) {
                    toast('导入成功：' + (res.message || ''));
                    setTimeout(function() { location.href = 'admin.php?page=sites'; }, 1000);
                } else {
                    toast(res.error || '导入失败', 'error');
                }
            }).catch(function() {
                toast('网络错误', 'error');
            });
        });
    }

    // ==================== 移动端侧边栏 ====================
    var mobileMenu = document.getElementById('adminMobileMenu');
    if (mobileMenu) {
        mobileMenu.addEventListener('click', function() {
            var sidebar = document.querySelector('.admin-sidebar');
            sidebar.classList.toggle('open');
        });

        document.addEventListener('click', function(e) {
            var sidebar = document.querySelector('.admin-sidebar');
            if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && e.target !== mobileMenu) {
                sidebar.classList.remove('open');
            }
        });
    }

})();
