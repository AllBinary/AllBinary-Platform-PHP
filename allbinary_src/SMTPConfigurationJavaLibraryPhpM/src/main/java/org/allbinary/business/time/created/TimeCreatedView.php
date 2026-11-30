<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time\created;

class TimeCreatedView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $timeCreated = null;
    public static $jci_TimeCreatedView = false;

    public static function jclinit() {
        if (self::$jci_TimeCreatedView) {
            return;
        }
        self::$jci_TimeCreatedView = true;
    }

    public function initFields_TimeCreatedView() {
        return $this;
    }
    public function jinit_TimeCreatedView_1_TimeCreated($timeCreated) {
        $this->jinit_Object_0();
        $this->initFields_TimeCreatedView();
        $this->setTimeCreated_1($timeCreated);
        return $this;
    }
    public function jinit_TimeCreatedView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_TimeCreatedView();
        $this->setTimeCreated_1((new \org\allbinary\business\time\created\TimeCreated())->jinit_TimeCreated_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node)));
        return $this;
    }
    public function toXmlNode_1($document) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED, $this->getTimeCreated_0()->toString_0());
    }
    public function getTimeCreated_0() {
        return $this->timeCreated;
    }
    public function setTimeCreated_1($timeCreated) {
        $this->timeCreated = $timeCreated;
    }
    public function jinit_TimeCreatedView_1($a1) {
        if (\JR::isA($a1, 'TimeCreated')) {
            return $this->jinit_TimeCreatedView_1_TimeCreated($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_TimeCreatedView_1_Node($a1);
        }
        return $this->jinit_TimeCreatedView_1_TimeCreated($a1);
    }
}

\org\allbinary\business\time\created\TimeCreatedView::jclinit();

