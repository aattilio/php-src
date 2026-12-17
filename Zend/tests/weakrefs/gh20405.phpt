--TEST--
GH-20405 (Accessing the object after WeakRef unreferencing results in use-after-free)
--FILE--
<?php
$w = new WeakMap;
$o = new stdClass;
$w[$o] = new class($r) {
	function __construct(public &$r) {}
	function __destruct() {
		$o = $this->r->get();
		register_shutdown_function(static function() use ($o) {});
	}
};
$r = WeakReference::create($o);
unset($o);
echo "ok\n";
?>
--EXPECT--
ok
