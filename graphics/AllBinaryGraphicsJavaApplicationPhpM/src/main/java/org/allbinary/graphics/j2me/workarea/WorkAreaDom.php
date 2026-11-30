<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea;

class WorkAreaDom extends \java\lang\Object_ {
    public $name = null;
    public $canvasNodeList = null;
    public static $jci_WorkAreaDom = false;
    public static $WORKAREA = 'workArea';
    public static $NAME = 'name';
    public static $FRAMES = 'frames';

    public static function jclinit() {
        if (self::$jci_WorkAreaDom) {
            return;
        }
        self::$jci_WorkAreaDom = true;
    }

    public function initFields_WorkAreaDom() {
        return $this;
    }
    public function jinit_WorkAreaDom_1($document) {
        $this->jinit_Object_0();
        $this->initFields_WorkAreaDom();
        $workAreaNodeList = $document->getElementsByTagName_1(self::$WORKAREA);
        if (($workAreaNodeList !== null)) {
            $numberOfworkAreas = $workAreaNodeList->getLength_0();
            if (($numberOfworkAreas == 1)) {
                $numberOfNodes = $workAreaNodeList->getLength_0();
                $nameNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$NAME, $workAreaNodeList->item_1(0)->getChildNodes_0());
                $nameTextNode = $nameNode->getFirstChild_0();
                $this->name = $nameTextNode->getNodeValue_0();
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Wrong Number of WorkAreas: ' . ($numberOfworkAreas))));
            }
            $this->canvasNodeList = \org\allbinary\dom\DomHelper::getInstance_0()->getChildrenWithoutTextNodes_2(self::$FRAMES, $workAreaNodeList->item_1(0)->getChildNodes_0());
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('workArea Node Not Found'));
        }
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getCanvasNodes_0() {
        return $this->canvasNodeList;
    }
}

\org\allbinary\graphics\j2me\workarea\WorkAreaDom::jclinit();

