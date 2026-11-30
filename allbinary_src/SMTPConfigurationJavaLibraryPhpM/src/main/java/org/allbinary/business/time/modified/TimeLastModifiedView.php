<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time\modified;

class TimeLastModifiedView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $timeLastModified = null;
    public static $jci_TimeLastModifiedView = false;

    public static function jclinit() {
        if (self::$jci_TimeLastModifiedView) {
            return;
        }
        self::$jci_TimeLastModifiedView = true;
    }

    public function initFields_TimeLastModifiedView() {
        return $this;
    }
    public function jinit_TimeLastModifiedView_1_TimeLastModified($timeLastModified) {
        $this->jinit_Object_0();
        $this->initFields_TimeLastModifiedView();
        $this->setTimeLastModified_1($timeLastModified);
        return $this;
    }
    public function jinit_TimeLastModifiedView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_TimeLastModifiedView();
        $this->setTimeLastModified_1((new \org\allbinary\business\time\modified\TimeLastModified())->jinit_TimeLastModified_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node)));
        return $this;
    }
    public function toXmlNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED, $this->getTimeLastModified_0()->toString_0());
    }
    public function getTimeLastModified_0() {
        return $this->timeLastModified;
    }
    public function setTimeLastModified_1($timeLastModified) {
        $this->timeLastModified = $timeLastModified;
    }
    public function jinit_TimeLastModifiedView_1($a1) {
        if (\JR::isA($a1, 'TimeLastModified')) {
            return $this->jinit_TimeLastModifiedView_1_TimeLastModified($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_TimeLastModifiedView_1_Node($a1);
        }
        return $this->jinit_TimeLastModifiedView_1_TimeLastModified($a1);
    }
}

\org\allbinary\business\time\modified\TimeLastModifiedView::jclinit();

