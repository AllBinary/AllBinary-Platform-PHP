<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category;

class CategoryUtil extends \java\lang\Object_ {
    public static $jci_CategoryUtil = false;

    public static function jclinit() {
        if (self::$jci_CategoryUtil) {
            return;
        }
        self::$jci_CategoryUtil = true;
    }

    public function initFields_CategoryUtil() {
        return $this;
    }
    public function jinit_CategoryUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryUtil();
        return $this;
    }
    public static function getPathLevel_1($categoryPath) {
        $count = \org\apache\commons\lang3\StringUtils::countMatches_2($categoryPath->toString_0(), \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        return $count;
    }
    public static function getNameFromNode_1($node) {
        $attributes = $node->getAttributes_0();
        $attrNode = $attributes->getNamedItem_1(\org\allbinary\business\category\CategoryData::getInstance_0()->LABEL);
        if (($attrNode !== null)) {
            return $attrNode->getValue_0();
        } else {
            $labelNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\business\category\CategoryData::getInstance_0()->LABEL, $node->getChildNodes_0());
            if (($labelNode !== null)) {
                return \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($labelNode);
            }
        }
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\business\category\CategoryUtil::jclinit();

