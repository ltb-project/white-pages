<?php
class SmartyPluginsTest extends PHPUnit\Framework\TestCase
{
    /**
     * Functions used as {fn($x)} in templates must be registered as
     * Smarty modifiers, else Smarty fails with "unknown modifier"
     */
    public function testModifiersAreRegistered()
    {
        if (!class_exists('Smarty')) {
            $smarty_class = getenv('SMARTY') ?: '/usr/share/php/smarty4/Smarty.class.php';
            if (!is_file($smarty_class)) {
                $this->markTestSkipped('Smarty not found');
            }
            require_once($smarty_class);
        }
        require_once(__DIR__ . '/../lib/smarty.inc.php');

        $compile_dir = sys_get_temp_dir() . '/wp_smarty_test_' . getmypid();
        mkdir($compile_dir);

        $smarty = new Smarty();
        $smarty->setCompileDir($compile_dir);
        register_smarty_plugins($smarty);

        $templates = array(
            '{convert_ldap_date($v)|date_format:"%Y-%m-%d"}' => '2020-03-04',
            '{convert_bytes($b)}'                           => '1 KB',
            '{foreach split_value($s,"$") as $f}[{$f}]{/foreach}' => '[a][b]',
            '{$flag|var_export:true}'                       => 'true',
        );
        $smarty->assign('v', '20200304120000Z');
        $smarty->assign('b', 1024);
        $smarty->assign('s', 'a$b');
        $smarty->assign('flag', true);

        try {
            foreach ($templates as $tpl => $expected) {
                $this->assertSame($expected, $smarty->fetch('string:' . $tpl), $tpl);
            }
        } finally {
            array_map('unlink', glob($compile_dir . '/*'));
            rmdir($compile_dir);
        }
    }
}
