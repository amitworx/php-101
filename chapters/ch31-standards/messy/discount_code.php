<?php
declare(strict_types=1);
namespace Shop;
use InvalidArgumentException;
use DateTimeImmutable;
class discount_code {
  const max = 50;
  public function __construct(public readonly string $code, public readonly int $percent){
    if($percent>self::max) throw new InvalidArgumentException("Too much");
  }
  function Describe() : string { return $this->code." gives ".$this->percent." percent"; }
}
