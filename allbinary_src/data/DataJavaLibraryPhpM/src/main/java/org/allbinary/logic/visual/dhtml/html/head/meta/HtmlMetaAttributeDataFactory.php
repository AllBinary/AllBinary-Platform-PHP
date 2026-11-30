<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\head\meta;

class HtmlMetaAttributeDataFactory extends \java\lang\Object_ {
    public $NAME = null;
    public $HTTP_EQUIV = null;
    public $CONTENT = null;
    public static $jci_HtmlMetaAttributeDataFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlMetaAttributeDataFactory) {
            return;
        }
        self::$jci_HtmlMetaAttributeDataFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory())->jinit_HtmlMetaAttributeDataFactory_0();
    }

    public function initFields_HtmlMetaAttributeDataFactory() {
        $this->NAME = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeData())->jinit_HtmlMetaAttributeData_2(0, 'HTMLMETA_ATTRIBUTE_NAME');
        $this->HTTP_EQUIV = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeData())->jinit_HtmlMetaAttributeData_2(1, 'HTMLMETA_ATTRIBUTE_HTTPEQUIV');
        $this->CONTENT = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeData())->jinit_HtmlMetaAttributeData_2(2, 'HTMLMETA_ATTRIBUTE_CONTENT');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HtmlMetaAttributeDataFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlMetaAttributeDataFactory();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::jclinit();

