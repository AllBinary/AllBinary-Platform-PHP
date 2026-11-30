<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition;

class AlwaysActionScriptConditionJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $alwaysActionScriptConditionInterface = null;
    public $alwaysActionJButton = null;
    public $alwaysActionJDialog = null;
    public $alwaysJComboBox = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $okJButton = null;
    public $titleJLabel = null;
    public static $jci_AlwaysActionScriptConditionJPanel = false;

    public static function jclinit() {
        if (self::$jci_AlwaysActionScriptConditionJPanel) {
            return;
        }
        self::$jci_AlwaysActionScriptConditionJPanel = true;
    }

    public function initFields_AlwaysActionScriptConditionJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AlwaysActionScriptConditionJPanel_1($alwaysActionScriptConditionInterface) {
        $this->jinit_JPanel_0();
        $this->initFields_AlwaysActionScriptConditionJPanel();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->alwaysActionScriptConditionInterface = $alwaysActionScriptConditionInterface;
        $this->set_0();
        return $this;
    }
    public function set_0() {
        if ($this->alwaysActionScriptConditionInterface->isIsOn_0()) {
            $this->alwaysJComboBox->setSelectedIndex_1(0);
        } else {
            $this->alwaysJComboBox->setSelectedIndex_1(1);
        }
        $this->alwaysActionScriptConditionInterface->log_0();
    }
    public function update_0() {
        if (($this->alwaysJComboBox->getSelectedIndex_0() == 0)) {
            $this->alwaysActionScriptConditionInterface->setIsOn_1(true);
        } else {
            $this->alwaysActionScriptConditionInterface->setIsOn_1(false);
        }
        $this->alwaysActionScriptConditionInterface->log_0();
    }
    public function getAlwaysActionJDialog_0() {
        return $this->alwaysActionJDialog;
    }
    public function setAlwaysActionJDialog_1($alwaysActionJDialog) {
        $this->alwaysActionJDialog = $alwaysActionJDialog;
    }
    public function initComponents_0() {
        $this->alwaysActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->titleJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->okJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->alwaysJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->alwaysActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->alwaysActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(250, 150));
        $this->titleJLabel->setText_1('Always Condition Options');
        $this->okJButton->setText_1('OK');
        $this->okJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1())->jinit_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1_1($this));
        $this->jLabel2->setText_1('On:');
        $this->alwaysJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr(['true', 'false'])));
        $alwaysActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->alwaysActionJDialog->getContentPane_0());
        $this->alwaysActionJDialog->getContentPane_0()->setLayout_1($alwaysActionJDialogLayout);
        $alwaysActionJDialogLayout->setHorizontalGroup_1($alwaysActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($alwaysActionJDialogLayout->createSequentialGroup_0()->addGroup_1($alwaysActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($alwaysActionJDialogLayout->createSequentialGroup_0()->addGap_3(47, 47, 47)->addGroup_1($alwaysActionJDialogLayout->createParallelGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, false)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $alwaysActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->jLabel2)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->alwaysJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addComponent_1($this->titleJLabel)))->addGroup_1($alwaysActionJDialogLayout->createSequentialGroup_0()->addGap_3(79, 79, 79)->addComponent_1($this->okJButton)))->addContainerGap_2(45, \java\lang\Short::$MAX_VALUE)));
        $alwaysActionJDialogLayout->setVerticalGroup_1($alwaysActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($alwaysActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->titleJLabel)->addGap_3(20, 20, 20)->addGroup_1($alwaysActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_4($this->alwaysJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel2))->addGap_3(15, 15, 15)->addComponent_1($this->okJButton)->addContainerGap_0()));
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(100, 0));
        $this->alwaysActionJButton->setText_1('Edit');
        $this->alwaysActionJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2())->jinit_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2_1($this));
        $this->jLabel1->setText_1('Always:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 33, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->alwaysActionJButton)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_1($this->alwaysActionJButton)));
    }
    public function okJButtonActionPerformed_1($evt) {
        $this->update_0();
        $this->getAlwaysActionJDialog_0()->setVisible_1(false);
    }
    public function alwaysActionJButtonActionPerformed_1($evt) {
        $this->getAlwaysActionJDialog_0()->setVisible_1(true);
    }
}

class AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okJButtonActionPerformed_1($evt);
        }
}

class AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->alwaysActionJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel::jclinit();
\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptConditionJPanel_AlwaysActionScriptConditionJPanel_Anon_initComponents_2::jclinit();

