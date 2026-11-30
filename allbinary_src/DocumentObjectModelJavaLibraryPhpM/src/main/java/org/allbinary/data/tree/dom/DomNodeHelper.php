<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class DomNodeHelper extends \java\lang\Object_ {
    public static $jci_DomNodeHelper = false;

    public static function jclinit() {
        if (self::$jci_DomNodeHelper) {
            return;
        }
        self::$jci_DomNodeHelper = true;
    }

    public function initFields_DomNodeHelper() {
        return $this;
    }
    public function jinit_DomNodeHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DomNodeHelper();
        return $this;
    }
    public static function getFirstChildElement_1($parentNode) {
        $node = $parentNode->getFirstChild_0();
        if ((($node !== null) && (!\JR::same($node->getNodeType_0(), \org\w3c\dom\Node::$ELEMENT_NODE)))) {
            $nodeList = $parentNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $node = $nodeList->item_1($index);
                if (($node->getNodeType_0() == 1)) {
                    break;
                }
            }
        }
        return $node;
    }
    public static function getTextNodeValue_1($node) {
        $nodeTextNode = $node->getFirstChild_0();
        if (($nodeTextNode !== null)) {
            return $nodeTextNode->getNodeValue_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
    }
    public static function getTextNodeValue_2($nodeName, $nodeList) {
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($nodeName, $nodeList);
        return \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node);
    }
    public static function getTextNodesValue_1($node) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $nodeList = $node->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $nodeTextNode = $nodeList->item_1($index);
            if ((\JR::same($nodeTextNode->getNodeType_0(), \org\w3c\dom\Node::$TEXT_NODE))) {
                if (($nodeTextNode !== null)) {
                    $stringBuffer->append_1($nodeTextNode->getNodeValue_0());
                }
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\data\tree\dom\DomNodeHelper::jclinit();

