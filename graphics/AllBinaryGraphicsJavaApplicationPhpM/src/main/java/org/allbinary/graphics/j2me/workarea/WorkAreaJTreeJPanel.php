<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea;

class WorkAreaJTreeJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $rootTreeNode = null;
    public $workAreaJTree = null;
    public $highlightedBasicArrayList = null;
    public $copyJMenuItem = null;
    public $deleteJMenuItem = null;
    public $itemJPopupMenu = null;
    public $itemJScrollPane1 = null;
    public $rotateJMenuItem = null;
    public $workAreaPropertiesJPanel = null;
    public static $jci_WorkAreaJTreeJPanel = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel = true;
    }

    public function initFields_WorkAreaJTreeJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_WorkAreaJTreeJPanel_1($workAreaName) {
        $this->jinit_JPanel_0();
        $this->initFields_WorkAreaJTreeJPanel();
        $this->initComponents_0();
        $this->rootTreeNode = (new \javax\swing\tree\DefaultMutableTreeNode())->jinit_DefaultMutableTreeNode_1($workAreaName);
        $this->workAreaPropertiesJPanel->removeAll_0();
        $this->updateTree_0();
        $this->highlightedBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function add_1($treeNode) {
        $this->rootTreeNode->add_1($treeNode);
    }
    public function updateTree_0() {
        $this->workAreaJTree = (new \org\allbinary\graphics\j2me\workarea\JTree())->jinit_JTree_1($this->rootTreeNode);
        $this->workAreaJTree->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1_1($this));
        $this->workAreaPropertiesJPanel->removeAll_0();
        $this->workAreaPropertiesJPanel->add_1($this->workAreaJTree);
    }
    public function getNode_1_TreePathA($treePathArray) {
        $basicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        if (($treePathArray !== null)) {
            $index = 0;
            for (; ($index < \count($treePathArray)); $index = \JR::i32($index + 1)) {
                $basicArrayList->add_1($this->getNode_1($treePathArray[$index]));
            }
        }
        return $basicArrayList;
    }
    public function getNode_1_TreePath($treePath) {
        if (($treePath !== null)) {
            $obj = $treePath->getPath_0();
            if (($obj !== null)) {
                $node = $obj[\JR::i32(\count($obj) - 1)];
                return $node;
            }
        }
        return null;
    }
    public function deselectAll_0() {
        $size = $this->highlightedBasicArrayList->size_0();
        $this->logUtil->putF_3(('size: ' . ($size)), $this, 'deselectAll');
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $node = $this->highlightedBasicArrayList->get_1($index);
            \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent())->jinit_MyGraphicItemEvent_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource())->jinit_MyGraphicItemEventSource_2(\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::$DESELECT, $node)));
        }
        $this->highlightedBasicArrayList->clear_0();
    }
    public function selectGraphicItem_1($node) {
        $this->highlightedBasicArrayList->add_1($node);
        \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent())->jinit_MyGraphicItemEvent_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource())->jinit_MyGraphicItemEventSource_2(\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::$SELECT, $node)));
    }
    public function removeGraphicItem_1($node) {
        \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent())->jinit_MyGraphicItemEvent_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource())->jinit_MyGraphicItemEventSource_2(\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::$DELETE, $node)));
    }
    public function removeCanvas_1($node) {
        \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEvent())->jinit_MyCanvasEvent_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventSource())->jinit_MyCanvasEventSource_2(\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::$DELETE, $node)));
    }
    public function remove_1($treePath) {
        $node = $this->getNode_1($treePath);
        if (($node !== null)) {
            if (($node->getUserObject_0() instanceof \org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel)) {
                $this->removeCanvas_1($node);
            } else {
                $this->removeGraphicItem_1($node);
            }
        }
        $parent = $node->getParent_0();
        $parent->remove_1($node);
    }
    public function copy_0() {
        $treePath = $this->workAreaJTree->getSelectionPath_0();
        $this->copy_1($treePath);
        $this->updateTree_0();
        $this->expand_0();
        $this->repaint_0();
    }
    public function copy_1($treePath) {
        $node = $this->getNode_1($treePath);
        if (($node !== null)) {
            if (($node->getUserObject_0() instanceof \org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel)) {
                \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEvent())->jinit_MyCanvasEvent_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventSource())->jinit_MyCanvasEventSource_2(\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::$DUPLICATE, $node)));
            } else {
                \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent())->jinit_MyGraphicItemEvent_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource())->jinit_MyGraphicItemEventSource_2(\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::$DUPLICATE, $node)));
            }
        }
    }
    public function rotate_2($treePath, $angle) {
        $node = $this->getNode_1($treePath);
        if (($node !== null)) {
            if (($node->getUserObject_0() instanceof \org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel)) {
                \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEvent())->jinit_MyCanvasEvent_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventSource())->jinit_MyCanvasEventSource_3(\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::$ROTATE, $angle, $node)));
            } else {
                \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent())->jinit_MyGraphicItemEvent_1((new \org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventSource())->jinit_MyGraphicItemEventSource_3(\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEventService::$ROTATE, $angle, $node)));
            }
        }
    }
    public function getRootTreeNode_0() {
        return $this->rootTreeNode;
    }
    public function expand_0() {
        $this->workAreaJTree->expandRow_1(0);
        $this->workAreaJTree->expandRow_1(1);
    }
    public function expand_1($treePath) {
        $this->workAreaJTree->expandPath_1($treePath);
    }
    public function initComponents_0() {
        $this->itemJPopupMenu = (new \javax\swing\JPopupMenu())->jinit_JPopupMenu_0();
        $this->deleteJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->copyJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->rotateJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->itemJScrollPane1 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->workAreaPropertiesJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->itemJPopupMenu->addPopupMenuListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1_1($this));
        $this->deleteJMenuItem->setText_1('Delete');
        $this->deleteJMenuItem->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2_1($this));
        $this->itemJPopupMenu->add_1($this->deleteJMenuItem);
        $this->copyJMenuItem->setText_1('Copy');
        $this->copyJMenuItem->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3_1($this));
        $this->itemJPopupMenu->add_1($this->copyJMenuItem);
        $this->rotateJMenuItem->setText_1('Rotate 45*');
        $this->rotateJMenuItem->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4_1($this));
        $this->itemJPopupMenu->add_1($this->rotateJMenuItem);
        $this->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 1));
        $this->workAreaPropertiesJPanel->addMouseListener_1((new \org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5())->jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5_1($this));
        $this->workAreaPropertiesJPanel->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 0));
        $this->itemJScrollPane1->setViewportView_1($this->workAreaPropertiesJPanel);
        $this->add_1($this->itemJScrollPane1);
    }
    public function rotateJMenuItemMousePressed_1($evt) {
        try {
            $treePath = $this->workAreaJTree->getSelectionPath_0();
            $this->rotate_2($treePath, 45);
            $this->updateTree_0();
            $this->expand_0();
            $this->repaint_0();
        } catch (\Throwable $jxN77221) {
            $jcN77221 = \JR::caught($jxN77221);
            if (($jcN77221 instanceof \java\lang\Exception)) {
                $e = $jcN77221;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'rotateJMenuItemMousePressed', $e);
            } else {
                throw $jxN77221;
            }
        }
    }
    public function workAreaJTreeMousePressed_1($evt) {
        try {
            $selectedTreePathArray = $this->workAreaJTree->getSelectionPaths_0();
            $list = $this->getNode_1($selectedTreePathArray);
            if (($list->size_0() > 0)) {
                if ((\JR::same((\JR::bitop('BINARY_AND', $evt->getModifiers_0(), $evt->BUTTON3_MASK)), $evt->BUTTON3_MASK))) {
                    $index = 0;
                    for (; ($index < \count($selectedTreePathArray)); $index = \JR::i32($index + 1)) {
                        $defaultMutableTreeNode = $list->get_1($index);
                        if (($defaultMutableTreeNode->getUserObject_0() instanceof \org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel)) {
                            $this->itemJPopupMenu->show_3($this, $evt->getX_0(), $evt->getY_0());
                        } else {
                            $this->itemJPopupMenu->show_3($this, $evt->getX_0(), $evt->getY_0());
                        }
                    }
                }
                if ((\JR::same((\JR::bitop('BINARY_AND', $evt->getModifiers_0(), $evt->BUTTON1_MASK)), $evt->BUTTON1_MASK))) {
                    $this->deselectAll_0();
                    $index = 0;
                    for (; ($index < \count($selectedTreePathArray)); $index = \JR::i32($index + 1)) {
                        $defaultMutableTreeNode = $list->get_1($index);
                        if (($defaultMutableTreeNode->getUserObject_0() instanceof \org\allbinary\graphics\j2me\workarea\canvas\CanvasTreeLabel)) {
                            \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::fire_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEvent())->jinit_MyCanvasEvent_1((new \org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventSource())->jinit_MyCanvasEventSource_2(\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::$SELECT, $defaultMutableTreeNode)));
                        } else {
                            $this->selectGraphicItem_1($defaultMutableTreeNode);
                        }
                    }
                }
            }
        } catch (\Throwable $jxN77512) {
            $jcN77512 = \JR::caught($jxN77512);
            if (($jcN77512 instanceof \java\lang\Exception)) {
                $e = $jcN77512;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'workAreaJTreeMousePressed', $e);
            } else {
                throw $jxN77512;
            }
        }
    }
    public function itemJPopupMenuPopupMenuWillBecomeInvisible_1($evt) {
    }
    public function itemJPopupMenuPopupMenuWillBecomeVisible_1($evt) {
    }
    public function copyJMenuItemMousePressed_1($evt) {
        try {
            $this->copy_0();
        } catch (\Throwable $jxN78724) {
            $jcN78724 = \JR::caught($jxN78724);
            if (($jcN78724 instanceof \java\lang\Exception)) {
                $e = $jcN78724;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'copyJMenuItemMousePressed', $e);
            } else {
                throw $jxN78724;
            }
        }
    }
    public function deleteJMenuItemMousePressed_1($evt) {
        try {
            $selectedTreePathArray = $this->workAreaJTree->getSelectionPaths_0();
            $index = 0;
            for (; ($index < \count($selectedTreePathArray)); $index = \JR::i32($index + 1)) {
                $treePath = $selectedTreePathArray[$index];
                $this->remove_1($treePath);
                $this->updateTree_0();
                $this->expand_0();
                $this->repaint_0();
            }
        } catch (\Throwable $jxN78909) {
            $jcN78909 = \JR::caught($jxN78909);
            if (($jcN78909 instanceof \java\lang\Exception)) {
                $e = $jcN78909;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'deleteJMenuItemMousePressed', $e);
            } else {
                throw $jxN78909;
            }
        }
    }
    public function workAreaPropertiesJPanelMousePressed_1($evt) {
    }
    public function getNode_1($a1) {
        if (\JR::isArr($a1)) {
            return $this->getNode_1_TreePathA($a1);
        }
        if (\JR::isA($a1, 'TreePath')) {
            return $this->getNode_1_TreePath($a1);
        }
        return $this->getNode_1_TreePathA($a1);
    }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->workAreaJTreeMousePressed_1($evt);
        }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \javax\swing\event\PopupMenuListener {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function popupMenuCanceled_1($evt) {
        }
        public function popupMenuWillBecomeInvisible_1($evt) {
            $this->jouter->itemJPopupMenuPopupMenuWillBecomeInvisible_1($evt);
        }
        public function popupMenuWillBecomeVisible_1($evt) {
            $this->jouter->itemJPopupMenuPopupMenuWillBecomeVisible_1($evt);
        }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->deleteJMenuItemMousePressed_1($evt);
        }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->copyJMenuItemMousePressed_1($evt);
        }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->rotateJMenuItemMousePressed_1($evt);
        }
}

class WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function mousePressed_1($evt) {
            $this->jouter->workAreaPropertiesJPanelMousePressed_1($evt);
        }
}

\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_updateTree_1::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\graphics\j2me\workarea\WorkAreaJTreeJPanel_WorkAreaJTreeJPanel_Anon_initComponents_5::jclinit();

