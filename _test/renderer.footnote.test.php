<?php

require_once __DIR__ . '/ODTTestUtils.php';

/**
 * @group plugin_odt_renderer
 * @group plugin_odt
 * @group plugins
 */
class plugin_odt_renderer_footnote_test extends DokuWikiTest {
    protected $pluginsEnabled = array('odt');

    public function test_repeated_footnote_in_list() {
        $files = array();
        $input = "  * First((same note)),\n  * Middle\n  * Last((same note))\n";
        ODTTestUtils::getRenderedODTDocument($files, $input);

        $xml = new DOMDocument();
        $this->assertTrue($xml->loadXML($files['content-xml'], LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING));
        $xpath = new DOMXPath($xml);
        $xpath->registerNamespace('text', 'urn:oasis:names:tc:opendocument:xmlns:text:1.0');
        $this->assertSame(3, $xpath->query('//text:list/text:list-item/text:p')->length);
        $this->assertSame(1, $xpath->query('//text:note')->length);
        $note = $xpath->evaluate('string(//text:list-item[1]//text:note/@text:id)');
        $this->assertNotSame('', $note);
        $this->assertSame($note, $xpath->evaluate('string(//text:list-item[3]//text:note-ref/@text:ref-name)'));
    }
}
