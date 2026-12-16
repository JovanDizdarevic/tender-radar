<?php
/**
 * Bootstrap 5 šabloni za PaginatorHelper.
 * Učitavaju se u src/View/AppView.php: addHelper('Paginator', ['templates' => 'app_paginator']).
 */
return [
    'nextActive' => '<li class="page-item"><a class="page-link" rel="next" href="{{url}}">{{text}}</a></li>',
    'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'prevActive' => '<li class="page-item"><a class="page-link" rel="prev" href="{{url}}">{{text}}</a></li>',
    'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'first' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'last' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'number' => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'current' => '<li class="page-item active" aria-current="page"><span class="page-link">{{text}}</span></li>',
    'ellipsis' => '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>',
    'sort' => '<a class="text-reset text-decoration-none" href="{{url}}">{{text}}</a>',
    'sortAsc' => '<a class="text-reset text-decoration-none asc" href="{{url}}">{{text}}</a>',
    'sortDesc' => '<a class="text-reset text-decoration-none desc" href="{{url}}">{{text}}</a>',
    'sortAscLocked' => '<a class="text-reset text-decoration-none asc locked" href="{{url}}">{{text}}</a>',
    'sortDescLocked' => '<a class="text-reset text-decoration-none desc locked" href="{{url}}">{{text}}</a>',
];
