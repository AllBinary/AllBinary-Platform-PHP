<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class DomNodeListHelper extends \java\lang\Object_ {
    public static $jci_DomNodeListHelper = false;

    public static function jclinit() {
        if (self::$jci_DomNodeListHelper) {
            return;
        }
        self::$jci_DomNodeListHelper = true;
    }

    public function initFields_DomNodeListHelper() {
        return $this;
    }

    public function jinit_DomNodeListHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DomNodeListHelper();
        return $this;
    }
    public static function getVector_1($nodeList) {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $nodeList->getLength_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $vector->add_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($nodeList->item_1($index)));
        }
        return $vector;
    }
}

\org\allbinary\data\tree\dom\DomNodeListHelper::jclinit();

