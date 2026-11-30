<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools\event;

class MyGraphicItemEventSource extends \java\lang\Object_ {
    public $command = null;
    public $treeNode = null;
    public $angle = 0.0;
    public static $jci_MyGraphicItemEventSource = false;

    public static function jclinit() {
        if (self::$jci_MyGraphicItemEventSource) {
            return;
        }
        self::$jci_MyGraphicItemEventSource = true;
    }

    public function initFields_MyGraphicItemEventSource() {
        $this->angle = 0.0;
        return $this;
    }
    public function jinit_MyGraphicItemEventSource_2($command, $treeNode) {
        $this->jinit_Object_0();
        $this->initFields_MyGraphicItemEventSource();
        $this->command = $command;
        $this->treeNode = $treeNode;
        return $this;
    }
    public function jinit_MyGraphicItemEventSource_3($command, $angle, $treeNode) {
        $this->jinit_Object_0();
        $this->initFields_MyGraphicItemEventSource();
        $this->command = $command;
        $this->treeNode = $treeNode;
        $this->setAngle_1($angle);
        return $this;
    }
    public function getCommand_0() {
        return $this->command;
    }
    public function getTreeNode_0() {
        return $this->treeNode;
    }
    public function getAngle_0() {
        return $this->angle;
    }
    public function setAngle_1($angle) {
        $this->angle = $angle;
    }
}

\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource::jclinit();

