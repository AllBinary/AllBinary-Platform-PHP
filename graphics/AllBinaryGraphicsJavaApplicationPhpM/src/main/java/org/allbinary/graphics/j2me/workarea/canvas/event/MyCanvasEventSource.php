<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas\event;

class MyCanvasEventSource extends \java\lang\Object_ {
    public $command = null;
    public $treeNode = null;
    public $angle = 0.0;
    public static $jci_MyCanvasEventSource = false;

    public static function jclinit() {
        if (self::$jci_MyCanvasEventSource) {
            return;
        }
        self::$jci_MyCanvasEventSource = true;
    }

    public function initFields_MyCanvasEventSource() {
        $this->angle = 0.0;
        return $this;
    }
    public function jinit_MyCanvasEventSource_2($command, $treeNode) {
        $this->jinit_Object_0();
        $this->initFields_MyCanvasEventSource();
        $this->command = $command;
        $this->treeNode = $treeNode;
        return $this;
    }
    public function jinit_MyCanvasEventSource_3($command, $angle, $treeNode) {
        $this->jinit_Object_0();
        $this->initFields_MyCanvasEventSource();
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

\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventSource::jclinit();

