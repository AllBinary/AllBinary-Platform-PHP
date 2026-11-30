<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions\script;

class GenericProfileActionScriptJPanel extends \javax\swing\JPanel implements \org\allbinary\input\automation\actions\script\JTreeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $defaultMutableTreeNode = null;
    public $genericProfileActionScript = null;
    public $actionScriptJTree = null;
    public $jScrollPane1 = null;
    public static $jci_GenericProfileActionScriptJPanel = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionScriptJPanel) {
            return;
        }
        self::$jci_GenericProfileActionScriptJPanel = true;
    }

    public function initFields_GenericProfileActionScriptJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->defaultMutableTreeNode = (new \javax\swing\tree\DefaultMutableTreeNode())->jinit_DefaultMutableTreeNode_1('Root');
        return $this;
    }
    public function jinit_GenericProfileActionScriptJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_GenericProfileActionScriptJPanel();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        return $this;
    }
    public function updateJTree_0() {
        $defaultTreeModel = (new \javax\swing\tree\DefaultTreeModel())->jinit_DefaultTreeModel_1($this->getGenericProfileActionScript_0());
        $this->getActionScriptJTree_0()->setModel_1($defaultTreeModel);
        $this->repaint_0();
        $this->logUtil->putF_3('Updated UI', $this, 'updateJTree');
    }
    public function getGenericProfileActionScript_0() {
        return $this->genericProfileActionScript;
    }
    public function setGenericProfileActionScript_1($genericProfileActionScript) {
        $this->genericProfileActionScript = $genericProfileActionScript;
    }
    public function getActionScriptJTree_0() {
        return $this->actionScriptJTree;
    }
    public function setActionScriptJTree_1($actionScriptJTree) {
        $this->actionScriptJTree = $actionScriptJTree;
    }
    public function initComponents_0() {
        $this->jScrollPane1 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->actionScriptJTree = (new \javax\swing\JTree())->jinit_JTree_0();
        $this->setLayout_1((new \java\awt\GridLayout())->jinit_GridLayout_2(1, 0));
        $this->actionScriptJTree->setPreferredSize_1((new \java\awt\Dimension())->jinit_Dimension_2(500, 500));
        $this->actionScriptJTree->addMouseListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1())->jinit_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1_1($this));
        $this->jScrollPane1->setViewportView_1($this->actionScriptJTree);
        $this->add_1($this->jScrollPane1);
    }
    public function actionScriptJTreeMouseReleased_1($evt) {
        $button = $evt->getButton_0();
        if (($button == \java\awt\event\MouseEvent::$BUTTON3)) {
            $treePath = $this->getActionScriptJTree_0()->getSelectionPath_0();
            if (($treePath !== null)) {
                $anyType = $treePath->getLastPathComponent_0();
                if (($anyType instanceof \org\allbinary\input\automation\actions\script\condition\CustomTreeNodeInterface)) {
                    $customTreeNodeInterface = $anyType;
                    $jPopupMenu = $customTreeNodeInterface->getJPopupMenu_0();
                    $jPopupMenu->show_3($evt->getSource_0(), $evt->getX_0(), $evt->getY_0());
                }
            }
        }
    }
    public function actionScriptJTreeMouseClicked_1($evt) {
    }
}

class GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1 extends \java\awt\event\MouseAdapter {
    public $jouter = null;
    public static $jci_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_MouseAdapter_0();
            $this->initFields_GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function mouseClicked_1($evt) {
            $this->jouter->actionScriptJTreeMouseClicked_1($evt);
        }
        public function mouseReleased_1($evt) {
            $this->jouter->actionScriptJTreeMouseReleased_1($evt);
        }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScriptJPanel::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScriptJPanel_GenericProfileActionScriptJPanel_Anon_initComponents_1::jclinit();

