<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html;

class HtmlTags extends \java\lang\Object_ {
    public $htmlTagVector = null;
    public static $jci_HtmlTags = false;

    public static function jclinit() {
        if (self::$jci_HtmlTags) {
            return;
        }
        self::$jci_HtmlTags = true;
    }

    public function initFields_HtmlTags() {
        return $this;
    }
    public function jinit_HtmlTags_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlTags();
        $this->htmlTagVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function get_1($index) {
        return $this->htmlTagVector->get_1($index);
    }
    public function add_1($htmlTag) {
        $this->htmlTagVector->add_1($htmlTag);
    }
    public function size_0() {
        return $this->htmlTagVector->size_0();
    }
}

\org\allbinary\logic\visual\dhtml\html\HtmlTags::jclinit();

