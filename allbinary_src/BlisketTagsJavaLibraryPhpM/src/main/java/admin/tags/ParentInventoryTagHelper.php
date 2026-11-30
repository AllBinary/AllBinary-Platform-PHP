<?php
// Generated Code Do Not Modify
namespace admin\tags;

class ParentInventoryTagHelper extends \java\lang\Object_ {
    public static $jci_ParentInventoryTagHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ParentInventoryTagHelper) {
            return;
        }
        self::$jci_ParentInventoryTagHelper = true;
        self::$instance = (new \admin\tags\ParentInventoryTagHelper())->jinit_ParentInventoryTagHelper_0();
    }

    public function initFields_ParentInventoryTagHelper() {
        return $this;
    }

    public function jinit_ParentInventoryTagHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_ParentInventoryTagHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isValid_2($tagClass, $parentTag) {
        if (($parentTag === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Must have parent tag.'));
        } else if ((!(($parentTag instanceof \tags\HelperTag)))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Must have at least a ');
            $stringBuffer->append_1('tags.HelperTag');
            $stringBuffer->append_1(' as parent');
            $stringBuffer->append_1('and not: ');
            $stringBuffer->append_1(\JR::getClass($parentTag)->getName_0());
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
        }
    }
}

\admin\tags\ParentInventoryTagHelper::jclinit();

