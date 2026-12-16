<?php
/**
 * Bootstrap 5 šabloni za FormHelper.
 * Učitavaju se u src/View/AppView.php: addHelper('Form', ['templates' => 'app_form']).
 */
return [
    'inputContainer' => '<div class="mb-3 input {{type}}{{required}}">{{content}}</div>',
    'inputContainerError' => '<div class="mb-3 input {{type}}{{required}} error">{{content}}{{error}}</div>',
    'label' => '<label class="form-label"{{attrs}}>{{text}}</label>',
    'input' => '<input type="{{type}}" name="{{name}}" class="form-control"{{attrs}}/>',
    'password' => '<input type="password" name="{{name}}" class="form-control"{{attrs}}/>',
    'textarea' => '<textarea name="{{name}}" class="form-control"{{attrs}}>{{value}}</textarea>',
    'select' => '<select name="{{name}}" class="form-select"{{attrs}}>{{content}}</select>',
];
