Есть список ul с классом simple и с li . 
У первого li из тега а удален collapsed и у дива collapse заменен на collapse in тк у input установлен атрибут checked . сделать проверку для остальных li, которые могут быть вложенны.

```html
<ul class="simple">
    <li><a class="text-success" href="#tree-widget-branch-0">
        <span class="glyphicon glyphicon-triangle-right"></span></a>Название1
        <input type="checkbox" id="productallform-category_id" class="pull-right" name="ProductAllForm[category_id][]" value="1713" checked="">
            <div id="tree-widget-branch-0" class="collapse in">
                <ul>
                    <li><a class="text-success" href="#tree-widget-branch-01">
                        <span class="glyphicon glyphicon-triangle-right"></span></a>Название4
                        <input type="checkbox" id="productallform-category_id" class="pull-right" name="ProductAllForm[category_id][]" value="1713" checked="">
                        <div id="tree-widget-branch-01" class="collapse in"></div>
                    </li>
                    
                    <li><a class="text-success collapsed" href="#tree-widget-branch-11">
                        <span class="glyphicon glyphicon-triangle-right"></span></a>Название5
                        <input type="checkbox" id="productallform-category_id" class="pull-right" name="ProductAllForm[category_id][]" value="1714">
                        <div id="tree-widget-branch-11" class="collapse"></div>
                    </li> 
                </ul>
            </div>
    </li>

    <li><a class="text-success collapsed" href="#tree-widget-branch-1">
        <span class="glyphicon glyphicon-triangle-right"></span></a>Название2
        <input type="checkbox" id="productallform-category_id" class="pull-right" name="ProductAllForm[category_id][]" value="1714">
        <div id="tree-widget-branch-1" class="collapse"></div>
    </li>
    
    <li><a class="text-success collapsed" href="#tree-widget-branch-2">
        <span class="glyphicon glyphicon-triangle-right"></span></a>Название3
        <input type="checkbox" id="productallform-category_id" class="pull-right" name="ProductAllForm[category_id][]" value="1715">
        <div id="tree-widget-branch-2" class="collapse"></div>
    </li>
</ul>
```



