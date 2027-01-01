<?php

declare(strict_types=1);

require __DIR__ . '/src/shop_schema.php';

use GraphQL\GraphQL;
use GraphQL\Validator\DocumentValidator;
use GraphQL\Validator\Rules\QueryComplexity;
use GraphQL\Validator\Rules\QueryDepth;

$rules = [...DocumentValidator::allRules(), new QueryDepth(5), new QueryComplexity(6)];
$many = '{ a: orders { id total } b: orders { id total } c: orders { id total } }';
$result = GraphQL::executeQuery(shopSchema(new ShopData()), $many, contextValue: ['id' => 9, 'admin' => true], validationRules: $rules);
echo $result->errors[0]->getMessage(), "\n";
