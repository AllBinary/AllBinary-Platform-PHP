<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions;

class GenericProfileActionJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $genericProfileAction = null;
    public $genericProfileActionScriptJPanel = null;
    public $blankProfileActionScriptJPanel = null;
    public $genericProfileActionScriptJScrollPane = null;
    public $ifJLabel = null;
    public $newAlwaysJButton = null;
    public $newColorAtJButton = null;
    public $newTimeIntervalJButton = null;
    public static $jci_GenericProfileActionJPanel = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionJPanel) {
            return;
        }
        self::$jci_GenericProfileActionJPanel = true;
    }

    public function initFields_GenericProfileActionJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfileActionJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_GenericProfileActionJPanel();
        $this->initComponents_0();
        return $this;
    }
    public function updateProfileActionUI_0() {
        $this->blankProfileActionScriptJPanel->removeAll_0();
        $genericProfileActionScriptJPanel = (new \org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScriptJPanel())->jinit_GenericProfileActionScriptJPanel_0();
        \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::getInstance_0()->set_1($genericProfileActionScriptJPanel);
        $this->setGenericProfileActionScriptJPanel_1($genericProfileActionScriptJPanel);
        $this->getGenericProfileActionScriptJPanel_0()->setGenericProfileActionScript_1($this->getGenericProfileAction_0()->getGenericProfileActionScript_0());
        $this->getGenericProfileActionScriptJPanel_0()->updateJTree_0();
        $layout = $this->blankProfileActionScriptJPanel->getLayout_0();
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 395, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->getGenericProfileActionScriptJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 256, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->getGenericProfileActionScriptJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
        $this->logUtil->putF_3('Updated UI', $this, 'updateUI');
    }
    public function getGenericProfileAction_0() {
        return $this->genericProfileAction;
    }
    public function setGenericProfileAction_1($genericProfileAction) {
        $this->genericProfileAction = $genericProfileAction;
    }
    public function getGenericProfileActionScriptJPanel_0() {
        return $this->genericProfileActionScriptJPanel;
    }
    public function setGenericProfileActionScriptJPanel_1($genericProfileActionScriptJPanel) {
        $this->genericProfileActionScriptJPanel = $genericProfileActionScriptJPanel;
    }
    public function initComponents_0() {
        $this->genericProfileActionScriptJScrollPane = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->blankProfileActionScriptJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->ifJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->newColorAtJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->newTimeIntervalJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->newAlwaysJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(440, 275));
        $this->setPreferredSize_1((new \java\awt\Dimension())->jinit_Dimension_2(440, 275));
        $this->genericProfileActionScriptJScrollPane->setPreferredSize_1((new \java\awt\Dimension())->jinit_Dimension_2(474, 270));
        $this->blankProfileActionScriptJPanel->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(400, 200));
        $blankProfileActionScriptJPanelLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->blankProfileActionScriptJPanel);
        $this->blankProfileActionScriptJPanel->setLayout_1($blankProfileActionScriptJPanelLayout);
        $blankProfileActionScriptJPanelLayout->setHorizontalGroup_1($blankProfileActionScriptJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 9996, \java\lang\Short::$MAX_VALUE));
        $blankProfileActionScriptJPanelLayout->setVerticalGroup_1($blankProfileActionScriptJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 9967, \java\lang\Short::$MAX_VALUE));
        $this->genericProfileActionScriptJScrollPane->setViewportView_1($this->blankProfileActionScriptJPanel);
        $this->ifJLabel->setText_1('Conditions:');
        $this->newColorAtJButton->setText_1('Color Range At');
        $this->newColorAtJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1())->jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1_1($this));
        $this->newTimeIntervalJButton->setText_1('Time Interval');
        $this->newTimeIntervalJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2())->jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2_1($this));
        $this->newAlwaysJButton->setText_1('Always On/Off');
        $this->newAlwaysJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3())->jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3_1($this));
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->ifJLabel)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->newColorAtJButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->newTimeIntervalJButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->newAlwaysJButton)->addContainerGap_2(61, \java\lang\Short::$MAX_VALUE))->addComponent_4($this->genericProfileActionScriptJScrollPane, \javax\swing\GroupLayout::$DEFAULT_SIZE, 440, \java\lang\Short::$MAX_VALUE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_4($this->ifJLabel, \javax\swing\GroupLayout::$PREFERRED_SIZE, 14, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->newColorAtJButton)->addComponent_1($this->newTimeIntervalJButton)->addComponent_1($this->newAlwaysJButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->genericProfileActionScriptJScrollPane, \javax\swing\GroupLayout::$DEFAULT_SIZE, 246, \java\lang\Short::$MAX_VALUE)));
    }
    public function newTimeIntervalJButtonActionPerformed_1($evt) {
        $this->logUtil->putF_3('New Time Interval Action Condition', $this, 'newTimeIntervalJButtonActionPerformed');
        $this->getGenericProfileAction_0()->getGenericProfileActionScript_0()->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptCondition())->jinit_TimeIntervalActionScriptCondition_0());
        $this->updateProfileActionUI_0();
    }
    public function newAlwaysJButtonActionPerformed_1($evt) {
        $this->logUtil->putF_3('New EveryTime Action Condition', $this, 'newEveryTimeJButtonActionPerformed');
        $this->getGenericProfileAction_0()->getGenericProfileActionScript_0()->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptCondition())->jinit_AlwaysActionScriptCondition_0());
        $this->updateProfileActionUI_0();
    }
    public function newColorAtJButtonActionPerformed_1($evt) {
        $this->logUtil->putF_3('New Color At Action Condition', $this, 'newColorAtJButtonActionPerformed');
        $this->getGenericProfileAction_0()->getGenericProfileActionScript_0()->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\ColorAtActionScriptCondition())->jinit_ColorAtActionScriptCondition_0());
        $this->updateProfileActionUI_0();
    }
}

class GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->newColorAtJButtonActionPerformed_1($evt);
        }
}

class GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->newTimeIntervalJButtonActionPerformed_1($evt);
        }
}

class GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->newAlwaysJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel_GenericProfileActionJPanel_Anon_initComponents_3::jclinit();

