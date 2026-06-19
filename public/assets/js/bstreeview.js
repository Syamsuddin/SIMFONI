/*!
 * BSTreeview - Bootstrap 5 Tree View Plugin
 * Simple tree view implementation for Bootstrap 5
 * Based on bootstrap-treeview
 */

(function($, window, document, undefined) {
    'use strict';

    var pluginName = "bstreeview";
    var defaults = {
        expandIcon: 'bi bi-chevron-right',
        collapseIcon: 'bi bi-chevron-down',
        emptyIcon: 'bi bi-dot',
        nodeIcon: '',
        selectedIcon: '',
        checkedIcon: 'bi bi-check-square',
        uncheckedIcon: 'bi bi-square',
        color: undefined,
        backColor: undefined,
        borderColor: undefined,
        onhoverColor: '#F5F5F5',
        selectedColor: '#FFFFFF',
        selectedBackColor: '#428bca',
        searchResultColor: '#D9534F',
        searchResultBackColor: undefined,
        enableLinks: false,
        highlightSelected: true,
        highlightSearchResults: true,
        showBorder: true,
        showIcon: true,
        showCheckbox: false,
        showTags: false,
        multiSelect: false,
        onNodeChecked: undefined,
        onNodeCollapsed: undefined,
        onNodeDisabled: undefined,
        onNodeEnabled: undefined,
        onNodeExpanded: undefined,
        onNodeSelected: undefined,
        onNodeUnchecked: undefined,
        onNodeUnselected: undefined,
        onSearchComplete: undefined,
        onSearchCleared: undefined,
        data: []
    };

    var Tree = function(element, options) {
        this.$element = $(element);
        this.elementId = element.id;
        this.styleId = this.elementId + '-style';
        this.options = $.extend({}, defaults, options);
        this.tree = [];
        this.nodes = [];

        this.init();
    };

    Tree.prototype = {
        remove: function() {
            this.destroy();
            $.removeData(this.$element[0], pluginName);
        },

        destroy: function() {
            if (!this.initialized) return;

            this.$wrapper.remove();
            this.$wrapper = null;

            // Switch off events
            this.$element.off('click');
            this.$element.off('nodeChecked');
            this.$element.off('nodeCollapsed');
            this.$element.off('nodeDisabled');
            this.$element.off('nodeEnabled');
            this.$element.off('nodeExpanded');
            this.$element.off('nodeSelected');
            this.$element.off('nodeUnchecked');
            this.$element.off('nodeUnselected');
            this.$element.off('searchComplete');
            this.$element.off('searchCleared');

            // Restore original element
            this.$element.removeClass('treeview');
            this.$element.removeAttr('tabindex');

            this.initialized = false;
        },

        init: function() {
            this.tree = $.extend(true, [], this.options.data);

            delete this.options.data;

            // Setup the tree
            this.setInitialStates({ nodes: this.tree }, 0);

            // Setup first node
            this.render();
        },

        setInitialStates: function(node, level) {
            if (!node.nodes) return;
            level += 1;

            var parent = node;
            var _this = this;
            $.each(node.nodes, function checkStates(index, node) {
                node.nodeId = _this.nodes.length;
                node.parentId = parent.nodeId;
                node.hasParent = parent.hasParent || parent.nodeId >= 0;
                if (!node.selectable) {
                    node.selectable = true;
                }
                if (!node.state) node.state = {};
                if (!node.state.checked) node.state.checked = false;
                if (!node.state.disabled) node.state.disabled = false;
                if (!node.state.expanded) node.state.expanded = false;
                if (!node.state.selected) node.state.selected = false;
                _this.nodes.push(node);

                if (node.nodes) {
                    _this.setInitialStates(node, level);
                }
            });
        },

        render: function() {
            var _this = this;

            if (!this.initialized) {
                // Setup first time only components
                this.$element.addClass('treeview');
                this.$wrapper = $(this.template.list);

                this.injectStyle();
                this.initialized = true;
            }

            this.$element.empty().append(this.$wrapper.empty());

            // Build tree
            if (this.tree && this.tree.length) {
                this.buildTree(this.tree, 0);
            }
        },

        buildTree: function(nodes, level) {
            if (!nodes) return;

            level += 1;
            var _this = this;

            $.each(nodes, function addNodes(id, node) {
                var treeItem = $(_this.template.item)
                    .addClass('node-' + _this.elementId)
                    .addClass(level == 1 ? 'node-parent' : '')
                    .attr('data-nodeid', node.nodeId)
                    .attr('data-level', level - 1);

                // Add state classes
                if (node.state) {
                    node.state.checked && treeItem.addClass('node-checked');
                    node.state.disabled && treeItem.addClass('node-disabled');
                    node.state.selected && treeItem.addClass('node-selected');
                    
                    if (node.state.expanded) {
                        treeItem.addClass('node-expanded');
                    } else {
                        treeItem.addClass('node-collapsed');
                    }
                }

                // Add content
                var item = $(_this.template.indent + _this.template.icon + _this.template.link);
                treeItem.append(item);

                // Set Expand/Collapse/Empty icon
                if (node.nodes && node.nodes.length > 0) {
                    var expandCollapseIcon = node.state.expanded ? _this.options.collapseIcon : _this.options.expandIcon;
                    item.find('.expand-icon').addClass(expandCollapseIcon);
                } else {
                    item.find('.expand-icon').addClass(_this.options.emptyIcon);
                }

                // Add node icon
                if (_this.options.showIcon) {
                    var nodeIcon = node.icon || _this.options.nodeIcon;
                    if (nodeIcon) {
                        item.find('.node-icon').addClass(nodeIcon);
                    }
                }

                // Add text
                item.find('.node-link').html(node.text || '');
                
                // Add href if available
                if (node.href) {
                    item.find('.node-link').attr('href', node.href);
                }

                _this.$wrapper.append(treeItem);

                // Recursively add child nodes
                if (node.nodes && node.state.expanded && node.nodes.length > 0) {
                    _this.buildTree(node.nodes, level);
                }
            });
        },

        template: {
            list: '<div class="list-group list-group-flush"></div>',
            item: '<div class="list-group-item list-group-item-action"></div>',
            indent: '<span class="indent"></span>',
            icon: '<span class="expand-icon"></span>',
            link: '<span class="node-icon"></span><a class="node-link" href="#"></a>'
        },

        injectStyle: function() {
            if ($('#' + this.styleId).length) return;

            var css = `
                .${this.elementId} .list-group-item {
                    border: none;
                    padding: 8px 12px;
                    cursor: pointer;
                }
                .${this.elementId} .expand-icon {
                    display: inline-block;
                    width: 16px;
                    margin-right: 8px;
                    text-align: center;
                    cursor: pointer;
                    user-select: none;
                }
                .${this.elementId} .node-icon {
                    margin-right: 8px;
                }
                .${this.elementId} .node-link {
                    text-decoration: none;
                    color: inherit;
                }
                .${this.elementId} .node-link:hover {
                    text-decoration: none;
                    color: inherit;
                }
                .${this.elementId} .list-group-item:hover {
                    background-color: ${this.options.onhoverColor};
                }
                .${this.elementId} .node-selected {
                    background-color: ${this.options.selectedBackColor};
                    color: ${this.options.selectedColor};
                }
            `;

            $('<style type="text/css" id="' + this.styleId + '">' + css + '</style>').appendTo('head');
        },

        // Events
        click: function(event) {
            var target = $(event.target);
            var node = this.getNode(target);
            var classList = target.attr('class') || '';

            if (node.state.disabled) return;

            if (classList.indexOf('expand-icon') !== -1) {
                this.toggleExpandedState(node, $.extend({}, { silent: false }));
            } else {
                if (node.selectable) {
                    this.toggleSelectedState(node, $.extend({}, { silent: false }));
                } else {
                    this.toggleExpandedState(node, $.extend({}, { silent: false }));
                }
            }
        },

        getNode: function(target) {
            var nodeId = target.closest('.list-group-item').attr('data-nodeid');
            var node = this.nodes[nodeId];

            if (!node) {
                console.log('Error: node does not exist');
            }
            return node;
        },

        toggleExpandedState: function(node, options) {
            if (!node) return;

            options = $.extend({}, { silent: false }, options);

            if (node.state.expanded) {
                this.collapseNode(node, options);
            } else {
                this.expandNode(node, options);
            }
        },

        collapseNode: function(node, options) {
            if (!node) return;
            
            node.state.expanded = false;

            if (!options.silent) {
                this.$element.trigger('nodeCollapsed', [node]);
            }

            this.render();
        },

        expandNode: function(node, options) {
            if (!node) return;

            node.state.expanded = true;

            if (!options.silent) {
                this.$element.trigger('nodeExpanded', [node]);
            }

            this.render();
        },

        toggleSelectedState: function(node, options) {
            if (!node) return;

            options = $.extend({}, { silent: false }, options);

            if (node.state.selected) {
                this.unselectNode(node, options);
            } else {
                this.selectNode(node, options);
            }
        },

        selectNode: function(node, options) {
            if (!node) return;

            if (!this.options.multiSelect) {
                $.each(this.nodes, function(index, node) {
                    node.state.selected = false;
                });
            }

            node.state.selected = true;

            if (!options.silent) {
                this.$element.trigger('nodeSelected', [node]);
            }

            this.render();
        },

        unselectNode: function(node, options) {
            if (!node) return;

            node.state.selected = false;

            if (!options.silent) {
                this.$element.trigger('nodeUnselected', [node]);
            }

            this.render();
        }
    };

    $.fn[pluginName] = function(options) {
        return this.each(function() {
            var data = $.data(this, pluginName);
            if (!data) {
                $.data(this, pluginName, (data = new Tree(this, options)));
                // Setup event handlers
                $(this).on('click', $.proxy(data.click, data));
            } else if (typeof options === 'string') {
                data[options]();
            }
        });
    };

})(jQuery, window, document);
