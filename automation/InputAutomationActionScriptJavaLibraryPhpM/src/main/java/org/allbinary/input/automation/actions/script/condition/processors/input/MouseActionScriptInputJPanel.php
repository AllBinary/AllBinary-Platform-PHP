<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class MouseActionScriptInputJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $mouseActionScriptInputInterface = null;
    public $button1JCheckBox = null;
    public $button2JCheckBox = null;
    public $inputAutomationTypeJComboBox = null;
    public $inputTypeJLabel = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $jLabel3 = null;
    public $jLabel4 = null;
    public $jLabel5 = null;
    public $jLabel6 = null;
    public $mouseActionJButton = null;
    public $mouseActionJDialog = null;
    public $mouseDelayJTextField = null;
    public $mouseXJTextField = null;
    public $mouseYJTextField = null;
    public $okJButton = null;
    public $titleJLabel = null;
    public static $jci_MouseActionScriptInputJPanel = false;

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInputJPanel) {
            return;
        }
        self::$jci_MouseActionScriptInputJPanel = true;
    }

    public function initFields_MouseActionScriptInputJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_MouseActionScriptInputJPanel_1($mouseActionScriptInputInterface) {
        $this->jinit_JPanel_0();
        $this->initFields_MouseActionScriptInputJPanel();
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::str($mouseActionScriptInputInterface)), $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->mouseActionScriptInputInterface = $mouseActionScriptInputInterface;
        $defaultComboBoxModel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_0();
        $defaultComboBoxModel->addElement_1(\org\allbinary\input\automation\robot\TempInputRobotNames::$LOW_NAME);
        $defaultComboBoxModel->addElement_1(\org\allbinary\input\automation\robot\TempInputRobotNames::$SYS_NAME);
        $defaultComboBoxModel->addElement_1(\org\allbinary\input\automation\robot\InputRobot::$NAME);
        $this->inputAutomationTypeJComboBox->setModel_1($defaultComboBoxModel);
        $this->set_0();
        return $this;
    }
    public function set_0() {
        $inputTypeComboBoxModel = $this->inputAutomationTypeJComboBox->getModel_0();
        $inputTypeComboBoxModel->setSelectedItem_1($this->mouseActionScriptInputInterface->getInputRobotInterface_0()->getName_0());
        if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK)) != 0)) {
            $this->button1JCheckBox->setSelected_1(true);
        } else {
            $this->button1JCheckBox->setSelected_1(false);
        }
        if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK)) != 0)) {
            $this->button2JCheckBox->setSelected_1(true);
        } else {
            $this->button2JCheckBox->setSelected_1(false);
        }
        $this->mouseDelayJTextField->setText_1(\java\lang\Integer::toString_1($this->mouseActionScriptInputInterface->getTime_0()));
        $this->mouseXJTextField->setText_1(\java\lang\Integer::toString_1($this->mouseActionScriptInputInterface->getPoint_0()->x));
        $this->mouseYJTextField->setText_1(\java\lang\Integer::toString_1($this->mouseActionScriptInputInterface->getPoint_0()->y));
        $this->mouseActionScriptInputInterface->log_0();
    }
    public function updateInputType_0() {
        $comboBoxModel = $this->inputAutomationTypeJComboBox->getModel_0();
        $selectedItem = $comboBoxModel->getSelectedItem_0();
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($selectedItem))) {
            $this->mouseActionScriptInputInterface->setInputRobotInterface_1(\org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_1($selectedItem));
        }
    }
    public function update_0() {
        $this->updateInputType_0();
        $this->mouseActionScriptInputInterface->setTime_1(\java\lang\Integer::valueOf_1($this->mouseDelayJTextField->getText_0()));
        $this->logUtil->putF_3(('Button State: ' . ($this->mouseActionScriptInputInterface->getButtonClicks_0())), $this, 'update');
        if ($this->button1JCheckBox->isSelected_0()) {
            if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK)) == 0)) {
                $this->mouseActionScriptInputInterface->setButtonClicks_1(\JR::bitop('BINARY_OR', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK));
                $this->logUtil->putF_3(('Button 1 Selected: ' . ($this->mouseActionScriptInputInterface->getButtonClicks_0())), $this, 'update');
            }
        } else {
            if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK)) != 0)) {
                $this->mouseActionScriptInputInterface->setButtonClicks_1(\JR::bitop('XOR', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON1_MASK));
                $this->logUtil->putF_3(('Button 1 Deselected: ' . ($this->mouseActionScriptInputInterface->getButtonClicks_0())), $this, 'update');
            }
        }
        if ($this->button2JCheckBox->isSelected_0()) {
            if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK)) == 0)) {
                $this->mouseActionScriptInputInterface->setButtonClicks_1(\JR::bitop('BINARY_OR', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK));
                $this->logUtil->putF_3(('Button 2 Selected: ' . ($this->mouseActionScriptInputInterface->getButtonClicks_0())), $this, 'update');
            }
        } else {
            if (((\JR::bitop('BINARY_AND', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK)) != 0)) {
                $this->mouseActionScriptInputInterface->setButtonClicks_1(\JR::bitop('XOR', $this->mouseActionScriptInputInterface->getButtonClicks_0(), \java\awt\event\InputEvent::$BUTTON2_MASK));
                $this->logUtil->putF_3(('Button 2 Deselected: ' . ($this->mouseActionScriptInputInterface->getButtonClicks_0())), $this, 'update');
            }
        }
        $mouseXString = $this->mouseXJTextField->getText_0();
        if (((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($mouseXString)) && \org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($mouseXString))) {
            $this->mouseActionScriptInputInterface->getPoint_0()->x = \java\lang\Integer::parseInt_1($mouseXString);
        }
        $mouseYString = $this->mouseYJTextField->getText_0();
        if (((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($mouseYString)) && \org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($mouseYString))) {
            $this->mouseActionScriptInputInterface->getPoint_0()->y = \java\lang\Integer::parseInt_1($mouseYString);
        }
        $this->mouseActionScriptInputInterface->log_0();
    }
    public function getMouseActionJDialog_0() {
        return $this->mouseActionJDialog;
    }
    public function setMouseActionJDialog_1($mouseActionJDialog) {
        $this->mouseActionJDialog = $mouseActionJDialog;
    }
    public function initComponents_0() {
        $this->mouseActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->titleJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->okJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel3 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->button1JCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->button2JCheckBox = (new \javax\swing\JCheckBox())->jinit_JCheckBox_0();
        $this->jLabel4 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->mouseXJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel5 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->mouseYJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->inputTypeJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->inputAutomationTypeJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->jLabel6 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->mouseDelayJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->mouseActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->mouseActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(275, 185));
        $this->titleJLabel->setText_1('Mouse Input Options');
        $this->okJButton->setText_1('OK');
        $this->okJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1())->jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1_1($this));
        $this->jLabel2->setText_1('Buttons:');
        $this->jLabel3->setText_1('Move To:');
        $this->button1JCheckBox->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE);
        $this->button1JCheckBox->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->button1JCheckBox->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->button2JCheckBox->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->TWO);
        $this->button2JCheckBox->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->button2JCheckBox->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->button2JCheckBox->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2())->jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2_1($this));
        $this->jLabel4->setText_1('x:');
        $this->mouseXJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->jLabel5->setText_1('y:');
        $this->mouseYJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->inputTypeJLabel->setText_1('Input Type:');
        $this->jLabel6->setText_1('Delay:');
        $this->mouseDelayJTextField->setText_1('100');
        $mouseActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->mouseActionJDialog->getContentPane_0());
        $this->mouseActionJDialog->getContentPane_0()->setLayout_1($mouseActionJDialogLayout);
        $mouseActionJDialogLayout->setHorizontalGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->inputTypeJLabel)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $mouseActionJDialogLayout->createSequentialGroup_0()->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $mouseActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->jLabel2)->addGap_3(25, 25, 25))->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jLabel3)->addComponent_1($this->jLabel6))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)))->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_5($this->mouseDelayJTextField, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 154, \java\lang\Short::$MAX_VALUE)->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->titleJLabel)->addGap_3(45, 45, 45))->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $mouseActionJDialogLayout->createSequentialGroup_0()->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->inputAutomationTypeJComboBox, 0, 154, \java\lang\Short::$MAX_VALUE))->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->button1JCheckBox)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->button2JCheckBox))->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->okJButton))->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->jLabel4)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 5, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->mouseXJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 59, \javax\swing\GroupLayout::$PREFERRED_SIZE)))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->jLabel5)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->mouseYJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 62, \java\lang\Short::$MAX_VALUE)))))->addContainerGap_0()));
        $mouseActionJDialogLayout->setVerticalGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($mouseActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->titleJLabel)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->inputTypeJLabel)->addComponent_4($this->inputAutomationTypeJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->jLabel2, \javax\swing\GroupLayout::$PREFERRED_SIZE, 15, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->button1JCheckBox)->addComponent_1($this->button2JCheckBox)))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel6)->addComponent_4($this->mouseDelayJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($mouseActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel3)->addComponent_1($this->jLabel4)->addComponent_1($this->jLabel5)->addComponent_4($this->mouseYJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->mouseXJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->okJButton)->addContainerGap_0()));
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(100, 0));
        $this->mouseActionJButton->setText_1('Edit');
        $this->mouseActionJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3())->jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3_1($this));
        $this->jLabel1->setText_1('Mouse:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 36, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->mouseActionJButton)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_1($this->mouseActionJButton)));
    }
    public function button2JCheckBoxActionPerformed_1($evt) {
    }
    public function okJButtonActionPerformed_1($evt) {
        try {
            $this->update_0();
            $this->getMouseActionJDialog_0()->setVisible_1(false);
        } catch (\Throwable $jxN77500) {
            $jcN77500 = \JR::caught($jxN77500);
            if (($jcN77500 instanceof \java\lang\Exception)) {
                $e = $jcN77500;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'okButtonActionPerformed', $e);
            } else {
                throw $jxN77500;
            }
        }
    }
    public function mouseActionJButtonActionPerformed_1($evt) {
        $this->getMouseActionJDialog_0()->setVisible_1(true);
    }
}

class MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okJButtonActionPerformed_1($evt);
        }
}

class MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->button2JCheckBoxActionPerformed_1($evt);
        }
}

class MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->mouseActionJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInputJPanel_MouseActionScriptInputJPanel_Anon_initComponents_3::jclinit();

