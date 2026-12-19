<?php
require_once __DIR__ . '/../lib/csv.inc.php';

class CsvTest extends PHPUnit\Framework\TestCase
{
    public function testOptionalUtf8Bom()
    {
        $rows = array(array('Name', 'City'), array('André', '東京'));
        $csv = "Name,City\nAndré,東京\n";

        $this->assertSame($csv, array2csv($rows));
        $this->assertSame($csv, array2csv($rows, false));
        $this->assertSame("\xEF\xBB\xBF" . $csv, array2csv($rows, true));
    }

    public function testEmptyExport()
    {
        $rows = array();
        $this->assertNull(array2csv($rows, true));
    }
}
