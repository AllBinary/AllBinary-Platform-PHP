<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class TagHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public $commonStrings = null;
    public static $jci_TagHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_TagHelperFactory) {
            return;
        }
        self::$jci_TagHelperFactory = true;
    }

    public function initFields_TagHelperFactory() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_TagHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TagHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\admin\taghelpers\TagHelperFactory::jclinit();

