<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition;

class TimeIntervalActionScriptConditionJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $timeIntervalActionScriptConditionInterface = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $okJButton = null;
    public $timeIntervalActionJButton = null;
    public $timeIntervalActionJDialog = null;
    public $timeIntervalJTextField = null;
    public $titleJLabel = null;
    public static $jci_TimeIntervalActionScriptConditionJPanel = false;

    public static function jclinit() {
        if (self::$jci_TimeIntervalActionScriptConditionJPanel) {
            return;
        }
        self::$jci_TimeIntervalActionScriptConditionJPanel = true;
    }

    public function initFields_TimeIntervalActionScriptConditionJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_TimeIntervalActionScriptConditionJPanel_1($timeIntervalActionScriptConditionInterface) {
        $this->jinit_JPanel_0();
        $this->initFields_TimeIntervalActionScriptConditionJPanel();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->timeIntervalActionScriptConditionInterface = $timeIntervalActionScriptConditionInterface;
        $this->set_0();
        return $this;
    }
    public function set_0() {
        $this->getTimeIntervalJTextField_0()->setText_1(\java\lang\Integer::toString_1($this->timeIntervalActionScriptConditionInterface->getTimeDelayHelper_0()->delay));
        $this->timeIntervalActionScriptConditionInterface->log_0();
    }
    public function update_0() {
        $this->timeIntervalActionScriptConditionInterface->getTimeDelayHelper_0()->delay = \java\lang\Integer::valueOf_1($this->getTimeIntervalJTextField_0()->getText_0());
        $this->timeIntervalActionScriptConditionInterface->log_0();
    }
    public function getTimeIntervalJTextField_0() {
        return $this->timeIntervalJTextField;
    }
    public function setTimeIntervalJTextField_1($timeIntervalJTextField) {
        $this->timeIntervalJTextField = $timeIntervalJTextField;
    }
    public function getTimeIntervalActionJDialog_0() {
        return $this->timeIntervalActionJDialog;
    }
    public function setTimeIntervalActionJDialog_1($timeIntervalActionJDialog) {
        $this->timeIntervalActionJDialog = $timeIntervalActionJDialog;
    }
    public function initComponents_0() {
        $this->timeIntervalActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->titleJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->okJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->timeIntervalJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->timeIntervalActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->timeIntervalActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(250, 150));
        $this->titleJLabel->setText_1('Time Interval Condition Options');
        $this->okJButton->setText_1('OK');
        $this->okJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1())->jinit_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1_1($this));
        $this->jLabel2->setText_1('Time (ms):');
        $timeIntervalActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->timeIntervalActionJDialog->getContentPane_0());
        $this->timeIntervalActionJDialog->getContentPane_0()->setLayout_1($timeIntervalActionJDialogLayout);
        $timeIntervalActionJDialogLayout->setHorizontalGroup_1($timeIntervalActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($timeIntervalActionJDialogLayout->createSequentialGroup_0()->addGroup_1($timeIntervalActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, $timeIntervalActionJDialogLayout->createSequentialGroup_0()->addGap_3(82, 82, 82)->addComponent_1($this->okJButton))->addGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, $timeIntervalActionJDialogLayout->createSequentialGroup_0()->addGap_3(32, 32, 32)->addGroup_1($timeIntervalActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($timeIntervalActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->jLabel2)->addGap_3(16, 16, 16)->addComponent_4($this->timeIntervalJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 85, \java\lang\Short::$MAX_VALUE))->addComponent_1($this->titleJLabel))))->addContainerGap_2(36, \java\lang\Short::$MAX_VALUE)));
        $timeIntervalActionJDialogLayout->setVerticalGroup_1($timeIntervalActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($timeIntervalActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->titleJLabel)->addGap_3(20, 20, 20)->addGroup_1($timeIntervalActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel2)->addComponent_4($this->timeIntervalJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGap_3(15, 15, 15)->addComponent_1($this->okJButton)->addContainerGap_0()));
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(100, 0));
        $this->timeIntervalActionJButton->setText_1('Edit');
        $this->timeIntervalActionJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2())->jinit_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2_1($this));
        $this->jLabel1->setText_1('Time Interval:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->timeIntervalActionJButton)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_1($this->timeIntervalActionJButton)));
    }
    public function okJButtonActionPerformed_1($evt) {
        $this->update_0();
        $this->getTimeIntervalActionJDialog_0()->setVisible_1(false);
    }
    public function timeIntervalActionJButtonActionPerformed_1($evt) {
        $this->getTimeIntervalActionJDialog_0()->setVisible_1(true);
    }
}

class TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okJButtonActionPerformed_1($evt);
        }
}

class TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->timeIntervalActionJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel::jclinit();
\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptConditionJPanel_TimeIntervalActionScriptConditionJPanel_Anon_initComponents_2::jclinit();

