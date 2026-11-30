<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea;

class WorkAreaJPanel extends \javax\swing\JPanel implements \org\allbinary\graphics\j2me\workarea\WorkAreaJPanelInterface, \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventListener, \java\util\EventListener, \java\lang\Runnable {
    public $logUtil = null;
    public $canvasJPanelList = null;
    public $canvasHolderJPanel = null;
    public $name = null;
    public $selectedFrame = 0;
    public $propertiesJPanel = null;
    public $workAreaJTreeJPanel = null;
    public $isPlaying = false;
    public $innerJPanel = null;
    public static $jci_WorkAreaJPanel = false;
    public static $document = null;

    public static function jclinit() {
        if (self::$jci_WorkAreaJPanel) {
            return;
        }
        self::$jci_WorkAreaJPanel = true;
    }

    public function initFields_WorkAreaJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->isPlaying = false;
        return $this;
    }
    public function jinit_WorkAreaJPanel_4($name, $dimension, $x, $y) {
        $this->jinit_JPanel_0();
        $this->initFields_WorkAreaJPanel();
        try {
            $this->initComponents_0();
            $this->name = $name;
            $this->initMyComponents_1($dimension);
            $this->workAreaJTreeJPanel = (new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel())->jinit_WorkAreaJTreeJPanel_1($this->name);
            $canvasJPanel = (new \org\allbinary\graphics\j2me\workarea\canvas\CanvasJPanel())->jinit_CanvasJPanel_4($this->workAreaJTreeJPanel, $this->getSize_0(), $x, $y);
            $this->canvasJPanelList->add_1($canvasJPanel);
            $this->selectedFrame = 0;
            $this->propertiesJPanel->set_1($this->workAreaJTreeJPanel);
            $this->canvasHolderJPanel->add_1($canvasJPanel);
        } catch (\Throwable $jxN78456) {
            $jcN78456 = \JR::caught($jxN78456);
            if (($jcN78456 instanceof \java\lang\Exception)) {
                $e = $jcN78456;
            throw \JR::t($e);
            } else {
                throw $jxN78456;
            }
        }
        return $this;
    }
    public function jinit_WorkAreaJPanel_2($workAreaDom, $dimension) {
        $this->jinit_JPanel_0();
        $this->initFields_WorkAreaJPanel();
        try {
            $this->initComponents_0();
            $this->name = $workAreaDom->getName_0();
            $this->initMyComponents_1($dimension);
            $canvasNodeList = $workAreaDom->getCanvasNodes_0();
            $numberOfFrames = $canvasNodeList->size_0();
            $index = 0;
            for (; ($index < $numberOfFrames); $index = \JR::i32($index + 1)) {
                $node = $canvasNodeList->get_1($index);
                $canvasJPanel = (new \org\allbinary\graphics\j2me\workarea\canvas\CanvasJPanel())->jinit_CanvasJPanel_3($this->workAreaJTreeJPanel, $this->getSize_0(), (new \org\allbinary\graphics\j2me\workarea\canvas\CanvasDom())->jinit_CanvasDom_1($node));
                $this->canvasJPanelList->add_1($canvasJPanel);
            }
            $this->selectedFrame = 0;
            $this->canvasHolderJPanel->add_1($this->getCurrentFrame_0());
            $this->propertiesJPanel->set_1($this->workAreaJTreeJPanel);
        } catch (\Throwable $jxN78943) {
            $jcN78943 = \JR::caught($jxN78943);
            if (($jcN78943 instanceof \java\lang\Exception)) {
                $e = $jcN78943;
            if (\org\allbinary\log\LOGGING::contains_1(\org\allbinary\log\LOGGING::$LOADINGERROR)) {
                $this->logUtil->put_4('Constructor Error', $this, 'WorkAreaJPanel', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN78943;
            }
        }
        return $this;
    }
    public function initMyComponents_1($dimension) {
        $this->workAreaJTreeJPanel = (new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel())->jinit_WorkAreaJTreeJPanel_1($this->name);
        $this->canvasHolderJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->canvasHolderJPanel->setSize_1($dimension);
        $this->canvasHolderJPanel->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 1));
        $this->setSize_1($dimension);
        $this->canvasJPanelList = (new \java\util\LinkedList())->jinit_LinkedList_0();
        $gridBagLayout = (new \org\allbinary\graphics\j2me\workarea\GridBagLayout())->jinit_GridBagLayout_0();
        $gridBagConstraints = (new \java\awt\GridBagConstraints())->jinit_GridBagConstraints_0();
        $this->innerJPanel->setLayout_1($gridBagLayout);
        $gridBagConstraints->gridx = 0;
        $gridBagConstraints->gridy = 0;
        $gridBagConstraints->gridwidth = 1;
        $gridBagConstraints->fill = \java\awt\GridBagConstraints::$BOTH;
        $gridBagConstraints->weightx = 0.05;
        $gridBagConstraints->weighty = 0.05;
        $toolJPanel = (new \org\allbinary\graphics\j2me\workarea\tools\ToolJPanel())->jinit_ToolJPanel_0();
        $gridBagLayout->setConstraints_2($toolJPanel, $gridBagConstraints);
        $this->innerJPanel->add_1($toolJPanel);
        $gridBagConstraints = (new \java\awt\GridBagConstraints())->jinit_GridBagConstraints_0();
        $gridBagConstraints->gridx = 1;
        $gridBagConstraints->gridy = 0;
        $gridBagConstraints->gridwidth = 6;
        $gridBagConstraints->fill = \java\awt\GridBagConstraints::$BOTH;
        $gridBagConstraints->weightx = 1;
        $gridBagConstraints->weighty = 1;
        $gridBagLayout->setConstraints_2($this->canvasHolderJPanel, $gridBagConstraints);
        $this->innerJPanel->add_1($this->canvasHolderJPanel);
        $gridBagConstraints = (new \java\awt\GridBagConstraints())->jinit_GridBagConstraints_0();
        $gridBagConstraints->gridx = 8;
        $gridBagConstraints->gridy = 0;
        $gridBagConstraints->gridwidth = \java\awt\GridBagConstraints::$REMAINDER;
        $gridBagConstraints->fill = \java\awt\GridBagConstraints::$BOTH;
        $gridBagConstraints->weightx = 0.1;
        $gridBagConstraints->weighty = 0.1;
        $this->propertiesJPanel = (new \org\allbinary\graphics\j2me\workarea\properties\PropertiesJPanel())->jinit_PropertiesJPanel_0();
        $gridBagLayout->setConstraints_2($this->propertiesJPanel, $gridBagConstraints);
        $this->innerJPanel->add_1($this->propertiesJPanel);
        \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::addListener_1($this);
    }
    public function getCanvasHashMap_0() {
        $canvasJPanelHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $size = $this->canvasJPanelList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $canvasJPanel = $this->canvasJPanelList->get_1($index);
            $canvasJPanelHashMap->put_2($canvasJPanel->getTreeNode_0(), \JR::box('Integer', $index));
        }
        return $canvasJPanelHashMap;
    }
    public function play_0() {
        $this->isPlaying = true;
    }
    public function stop_0() {
        $this->isPlaying = false;
    }
    public function isPlaying_0() {
        return $this->isPlaying;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function disableCanvas_0() {
        $this->canvasHolderJPanel->removeAll_0();
    }
    public function enableCanvas_0() {
        $this->canvasHolderJPanel->add_1($this->getCurrentFrame_0());
    }
    public function deselect_0() {
        parent::setVisible_1(false);
    }
    public function select_0() {
        parent::setVisible_1(true);
        if (($this->canvasHolderJPanel->getComponentCount_0() == 1)) {
            $component = $this->canvasHolderJPanel->getComponent_1(0);
            if (($component !== null)) {
                $component->repaint_0();
            }
        }
    }
    public function changeZoom_1($factor) {
        $size = $this->canvasJPanelList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $canvasJPanel = $this->canvasJPanelList->get_1($index);
            $canvasJPanel->getGrid_0()->setZoom_1(\JR::i32($canvasJPanel->getGrid_0()->getZoom_0() + $factor));
        }
    }
    public function getCurrentFrame_0() {
        return $this->canvasJPanelList->get_1($this->selectedFrame);
    }
    public function initDuplicate_1($newCanvasJPanel) {
        if (($newCanvasJPanel !== null)) {
            $this->canvasJPanelList->add_1($newCanvasJPanel);
            $this->select_1(\JR::i32($this->canvasJPanelList->size_0() - 1));
        }
    }
    public function duplicate_1_MutableTreeNode($treeNode) {
        $canvasJPanelHashMap = $this->getCanvasHashMap_0();
        if ($canvasJPanelHashMap->containsKey_1($treeNode)) {
            $frameInteger = $canvasJPanelHashMap->get_1($treeNode);
            $canvasJPanel = $this->canvasJPanelList->get_1(\JN::intValue_0($frameInteger));
            $this->initDuplicate_1($canvasJPanel->duplicate_0());
        }
    }
    public function autoRotate_2($increments, $totalAngle) {
        $incrementAngle = (\JR::idiv($totalAngle, $increments));
        $index = 1;
        for (; ($index < $increments); $index = \JR::i32($index + 1)) {
            $canvasJPanel = $this->getCurrentFrame_0();
            $newCanvasJPanel = $canvasJPanel->duplicate_0();
            $newCanvasJPanel->setAngle_1(\JR::i32($incrementAngle * $index));
            $this->initDuplicate_1($newCanvasJPanel);
        }
    }
    public function explodeAll_0() {
        $canvasJPanel = $this->getCurrentFrame_0();
        $canvasJPanel->explodeAll_0();
    }
    public function autoExplode_2($numberOfFrames, $explodeType) {
        $index = 1;
        for (; ($index < $numberOfFrames); $index = \JR::i32($index + 1)) {
            $canvasJPanel = $this->getCurrentFrame_0();
            $newCanvasJPanel = $canvasJPanel->duplicate_0();
            $newCanvasJPanel->explode_2(\JR::i32($index + 1), $explodeType);
            $this->initDuplicate_1($newCanvasJPanel);
        }
    }
    public function autoMirror_0() {
        $canvasJPanel = $this->getCurrentFrame_0();
        $newCanvasJPanel = $canvasJPanel->duplicate_0();
        $newCanvasJPanel->mirror_0();
        $this->initDuplicate_1($newCanvasJPanel);
    }
    public function select_1_int($index) {
        if (($index < $this->canvasJPanelList->size_0())) {
            $canvasJPanel = $this->canvasJPanelList->get_1($index);
            if (($canvasJPanel !== null)) {
                $this->canvasHolderJPanel->removeAll_0();
                $this->canvasHolderJPanel->add_1($canvasJPanel);
                $this->selectedFrame = $index;
                $canvasJPanel->changed_0();
                $this->canvasHolderJPanel->repaint_0();
                $canvasJPanel->repaint_0();
            }
        }
    }
    public function select_1_MutableTreeNode($treeNode) {
        $canvasJPanelHashMap = $this->getCanvasHashMap_0();
        $frameInteger = $canvasJPanelHashMap->get_1($treeNode);
        if (($frameInteger !== null)) {
            $this->select_1(\JN::intValue_0($frameInteger));
        }
    }
    public static function getDocument_0() {
        return self::$document;
    }
    public function toDocument_0() {
        self::$document = \org\allbinary\dom\DomHelper::getInstance_0()->createDocument_0();
        $workAreaNode = self::$document->createElement_1(\org\allbinary\graphics\j2me\workarea\WorkAreaDom::$WORKAREA);
        $nameNode = self::$document->createElement_1(\org\allbinary\graphics\j2me\workarea\WorkAreaDom::$NAME);
        $nameTextNode = self::$document->createTextNode_1($this->name);
        $nameNode->appendChild_1($nameTextNode);
        $framesNode = self::$document->createElement_1(\org\allbinary\graphics\j2me\workarea\WorkAreaDom::$FRAMES);
        $size = $this->canvasJPanelList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $canvasJPanel = $this->canvasJPanelList->get_1($index);
            $framesNode->appendChild_1($canvasJPanel->toDom_0());
        }
        $workAreaNode->appendChild_1($nameNode);
        $workAreaNode->appendChild_1($framesNode);
        self::$document->appendChild_1($workAreaNode);
        return self::$document;
    }
    public function initComponents_0() {
        $this->innerJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 1));
        $this->innerJPanel->addKeyListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1())->jinit_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1_1($this));
        $this->add_1($this->innerJPanel);
    }
    public function innerJPanelKeyReleased_1($evt) {
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1('Key Pressed1');
    }
    public function innerJPanelKeyPressed_1($evt) {
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1('Key Pressed2');
    }
    public function innerJPanelKeyTyped_1($evt) {
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1('Key Pressed3');
    }
    public function keyPressed_1($keyEvent) {
        $this->getCurrentFrame_0()->keyPressed_1($keyEvent);
    }
    public function keyReleased_1($keyEvent) {
    }
    public function keyTyped_1($keyEvent) {
    }
    public function delete_1($evt) {
        $canvasJPanelHashMap = $this->getCanvasHashMap_0();
        if ($canvasJPanelHashMap->containsKey_1($evt->getTreeNode_0())) {
            $this->canvasHolderJPanel->removeAll_0();
            $frameInt = $canvasJPanelHashMap->get_1($evt->getTreeNode_0());
            $this->canvasJPanelList->remove_1(\JN::intValue_0($frameInt));
            $this->select_1(\JN::intValue_0($frameInt));
        }
    }
    public function duplicate_1_MyCanvasEvent($evt) {
        $this->duplicate_1($evt->getTreeNode_0());
    }
    public function select_1_MyCanvasEvent($evt) {
        $this->select_1($evt->getTreeNode_0());
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1('Frame Selected');
    }
    public function rotate_1($evt) {
        $canvasJPanelHashMap = $this->getCanvasHashMap_0();
        $treeNode = $evt->getTreeNode_0();
        $frameInt = $canvasJPanelHashMap->get_1($evt->getTreeNode_0());
        $canvasJPanel = $this->canvasJPanelList->get_1(\JN::intValue_0($frameInt));
        if (($canvasJPanel !== null)) {
            $canvasJPanel->addAngle_1($evt->getAngle_0());
            $this->select_1(\JN::intValue_0($frameInt));
        }
        \org\allbinary\graphics\j2me\StatusFactory::getInstance_0()->setStatus_1('Canvas Rotated');
    }
    public function explode_1($evt) {
        $this->explodeAll_0();
    }
    public function autoExplode_1($evt) {
        $this->autoExplode_2(10, 0);
    }
    public function center_0() {
        $canvasJPanel = $this->getCurrentFrame_0();
        $canvasJPanel->center_0();
    }
    public function center_1($evt) {
        $this->center_0();
    }
    public function run_0() {
        try {
            while (true) {
                if ($this->isPlaying_0()) {
                    $size = $this->canvasJPanelList->size_0();
                    $index = 0;
                    for (; ($index < $size); $index = \JR::i32($index + 1)) {
                        if ((!$this->isPlaying_0())) {
                            break;
                        }
                        $this->select_1($index);
                        \java\lang\Thread::sleep_1(100);
                    }
                } else {
                    \java\lang\Thread::sleep_1(500);
                }
                \java\lang\Thread::sleep_1(250);
            }
        } catch (\Throwable $jxN87090) {
            $jcN87090 = \JR::caught($jxN87090);
            if (($jcN87090 instanceof \java\lang\Exception)) {
                $e = $jcN87090;
            } else {
                throw $jxN87090;
            }
        }
    }
    public function duplicate_1($a1) {
        if (\JR::isA($a1, 'MutableTreeNode')) {
            return $this->duplicate_1_MutableTreeNode($a1);
        }
        if (\JR::isA($a1, 'MyCanvasEvent')) {
            return $this->duplicate_1_MyCanvasEvent($a1);
        }
        return $this->duplicate_1_MutableTreeNode($a1);
    }
    public function select_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->select_1_int($a1);
        }
        if (\JR::isA($a1, 'MutableTreeNode')) {
            return $this->select_1_MutableTreeNode($a1);
        }
        if (\JR::isA($a1, 'MyCanvasEvent')) {
            return $this->select_1_MyCanvasEvent($a1);
        }
        return $this->select_1_int($a1);
    }
}

class WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1 extends \java\awt\event\KeyAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_KeyAdapter_0();
            $this->initFields_WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function keyTyped_1($evt) {
            $this->jouter->innerJPanelKeyTyped_1($evt);
        }
        public function keyPressed_1($evt) {
            $this->jouter->innerJPanelKeyPressed_1($evt);
        }
        public function keyReleased_1($evt) {
            $this->jouter->innerJPanelKeyReleased_1($evt);
        }
}

\org\allbinary\graphics\j2me\workarea\WorkAreaJPanel::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJPanel_WorkAreaJPanel_Anon_initComponents_1::jclinit();

