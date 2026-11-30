<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class KeyboardActionScriptInputJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $keyActionScriptInputInterface = null;
    public $addKeyJLabel = null;
    public $delayBetweenJLabel = null;
    public $delayJTextField = null;
    public $holdTimeJLabel = null;
    public $inputAutomationTypeJComboBox = null;
    public $inputTypeJLabel = null;
    public $jLabel1 = null;
    public $jPanel1 = null;
    public $keyActionJButton = null;
    public $keyActionJDialog = null;
    public $keyIntegerJComboBox = null;
    public $keyNameJComboBox = null;
    public $normalJRadioButton = null;
    public $okJButton = null;
    public $pressJRadioButton = null;
    public $releaseJRadioButton = null;
    public $sequenceJRadioButton = null;
    public $simultaneousJRadioButton = null;
    public $testJLabel = null;
    public $textJTextField = null;
    public $timeJTextField = null;
    public $titleJLabel = null;
    public static $jci_KeyboardActionScriptInputJPanel = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_KeyboardActionScriptInputJPanel_1($keyActionScriptInputInterface) {
        $this->jinit_JPanel_0();
        $this->initFields_KeyboardActionScriptInputJPanel();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->initComponents_0();
        $this->keyActionScriptInputInterface = $keyActionScriptInputInterface;
        $defaultComboBoxModel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_0();
        $defaultComboBoxModel->addElement_1(\org\allbinary\input\automation\robot\TempInputRobotNames::$DX_NAME);
        $defaultComboBoxModel->addElement_1(\org\allbinary\input\automation\robot\InputRobot::$NAME);
        $this->inputAutomationTypeJComboBox->setModel_1($defaultComboBoxModel);
        $this->keyNameJComboBox->setModel_1(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyNameDefaultComboBoxModelFactory::getInstance_0());
        $this->keyIntegerJComboBox->setModel_1(\org\allbinary\input\automation\actions\script\condition\processors\input\KeyCharDefaultComboBoxModelFactory::getInstance_0());
        if ($this->keyActionScriptInputInterface->isNormal_0()) {
            $this->normalJRadioButton->setSelected_1(true);
            $this->pressJRadioButton->setSelected_1(false);
            $this->releaseJRadioButton->setSelected_1(false);
        } else if ($this->keyActionScriptInputInterface->isPress_0()) {
            $this->normalJRadioButton->setSelected_1(false);
            $this->pressJRadioButton->setSelected_1(true);
            $this->releaseJRadioButton->setSelected_1(false);
        } else if ($this->keyActionScriptInputInterface->isRelease_0()) {
            $this->normalJRadioButton->setSelected_1(false);
            $this->pressJRadioButton->setSelected_1(false);
            $this->releaseJRadioButton->setSelected_1(true);
        }
        $this->set_0();
        return $this;
    }
    public function set_0() {
        $inputTypeComboBoxModel = $this->inputAutomationTypeJComboBox->getModel_0();
        $inputTypeComboBoxModel->setSelectedItem_1($this->keyActionScriptInputInterface->getInputRobotInterface_0()->getName_0());
        $this->textJTextField->setText_1($this->keyActionScriptInputInterface->getText_0());
        $this->delayJTextField->setText_1(\java\lang\Integer::toString_1($this->keyActionScriptInputInterface->getDelayBetweenKeys_0()));
        $this->timeJTextField->setText_1(\java\lang\Integer::toString_1($this->keyActionScriptInputInterface->getTime_0()));
        $this->keyActionScriptInputInterface->log_0();
    }
    public function updateInputType_0() {
        $comboBoxModel = $this->inputAutomationTypeJComboBox->getModel_0();
        $selectedItem = $comboBoxModel->getSelectedItem_0();
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($selectedItem))) {
            $this->keyActionScriptInputInterface->setInputRobotInterface_1(\org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_1($selectedItem));
        }
    }
    public function getSelectedKey_0() {
        $comboBoxModel = $this->keyNameJComboBox->getModel_0();
        $selectedItem = $comboBoxModel->getSelectedItem_0();
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($selectedItem))) {
            return \org\allbinary\input\KeySingletonFactory::getHashtable_0()->get_1($selectedItem);
        }
        return null;
    }
    public function updateKeys_0() {
        $text = $this->textJTextField->getText_0();
        $this->keyActionScriptInputInterface->setText_1($text);
    }
    public function update_0() {
        $this->updateInputType_0();
        $this->updateKeys_0();
        $this->keyActionScriptInputInterface->setTime_1(\JV::intValue_0(\java\lang\Integer::valueOf_1($this->timeJTextField->getText_0())));
        $this->keyActionScriptInputInterface->log_0();
    }
    public function getKeyActionJDialog_0() {
        return $this->keyActionJDialog;
    }
    public function setKeyActionJDialog_1($keyActionJDialog) {
        $this->keyActionJDialog = $keyActionJDialog;
    }
    public function initComponents_0() {
        $this->keyActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->titleJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->addKeyJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->keyNameJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->timeJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->holdTimeJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->inputAutomationTypeJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->inputTypeJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->delayJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->delayBetweenJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->testJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->textJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->pressJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->releaseJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->normalJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->simultaneousJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->sequenceJRadioButton = (new \javax\swing\JRadioButton())->jinit_JRadioButton_0();
        $this->jPanel1 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->okJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->keyIntegerJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->keyActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->keyActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(255, 280));
        $this->titleJLabel->setHorizontalAlignment_1(\javax\swing\SwingConstants::$CENTER);
        $this->titleJLabel->setText_1('Keyboard Input Options');
        $this->addKeyJLabel->setText_1('Add Key:');
        $this->keyNameJComboBox->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1_1($this));
        $this->timeJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->holdTimeJLabel->setText_1('Hold Time (ms):');
        $this->inputTypeJLabel->setText_1('Input Type:');
        $this->delayJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->delayBetweenJLabel->setText_1('Delay Between Keys (ms):');
        $this->testJLabel->setText_1('Text:');
        $this->textJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->pressJRadioButton->setText_1('Press');
        $this->pressJRadioButton->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->pressJRadioButton->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->pressJRadioButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2_1($this));
        $this->releaseJRadioButton->setText_1('Release');
        $this->releaseJRadioButton->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->releaseJRadioButton->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->releaseJRadioButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3_1($this));
        $this->normalJRadioButton->setSelected_1(true);
        $this->normalJRadioButton->setText_1('Normal');
        $this->normalJRadioButton->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->normalJRadioButton->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->normalJRadioButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4_1($this));
        $this->simultaneousJRadioButton->setSelected_1(true);
        $this->simultaneousJRadioButton->setText_1('Simultaneous');
        $this->simultaneousJRadioButton->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->simultaneousJRadioButton->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->simultaneousJRadioButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5_1($this));
        $this->sequenceJRadioButton->setText_1('Sequence');
        $this->sequenceJRadioButton->setBorder_1(\javax\swing\BorderFactory::createEmptyBorder_4(0, 0, 0, 0));
        $this->sequenceJRadioButton->setMargin_1((new \java\awt\Insets())->jinit_Insets_4(0, 0, 0, 0));
        $this->sequenceJRadioButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6_1($this));
        $this->okJButton->setText_1('OK');
        $this->okJButton->setHorizontalTextPosition_1(\javax\swing\SwingConstants::$CENTER);
        $this->okJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7_1($this));
        $this->jPanel1->add_1($this->okJButton);
        $this->keyIntegerJComboBox->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8_1($this));
        $keyActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->keyActionJDialog->getContentPane_0());
        $this->keyActionJDialog->getContentPane_0()->setLayout_1($keyActionJDialogLayout);
        $keyActionJDialogLayout->setHorizontalGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addGroup_1($keyActionJDialogLayout->createParallelGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, false)->addComponent_4($this->addKeyJLabel, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->inputTypeJLabel, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addComponent_4($this->inputAutomationTypeJComboBox, 0, 148, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->textJTextField, \javax\swing\GroupLayout::$Alignment->LEADING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 148, \java\lang\Short::$MAX_VALUE)->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addComponent_4($this->keyNameJComboBox, 0, 101, \java\lang\Short::$MAX_VALUE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->keyIntegerJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, 41, \javax\swing\GroupLayout::$PREFERRED_SIZE))))->addComponent_4($this->testJLabel, \javax\swing\GroupLayout::$PREFERRED_SIZE, 60, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->normalJRadioButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->pressJRadioButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->releaseJRadioButton)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 48, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $keyActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->holdTimeJLabel)->addGap_3(22, 22, 22)->addComponent_4($this->timeJTextField, \javax\swing\GroupLayout::$DEFAULT_SIZE, 113, \java\lang\Short::$MAX_VALUE))->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->delayBetweenJLabel)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 15, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->delayJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 68, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->simultaneousJRadioButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->sequenceJRadioButton)))->addContainerGap_0())->addComponent_5($this->titleJLabel, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 229, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$DEFAULT_SIZE, 229, \java\lang\Short::$MAX_VALUE));
        $keyActionJDialogLayout->setVerticalGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($keyActionJDialogLayout->createSequentialGroup_0()->addComponent_1($this->titleJLabel)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->inputTypeJLabel)->addComponent_4($this->inputAutomationTypeJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->addKeyJLabel)->addComponent_4($this->keyIntegerJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_4($this->keyNameJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->testJLabel)->addComponent_4($this->textJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->pressJRadioButton)->addComponent_1($this->normalJRadioButton)->addComponent_1($this->releaseJRadioButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->holdTimeJLabel)->addComponent_4($this->timeJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->delayBetweenJLabel)->addComponent_4($this->delayJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($keyActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->simultaneousJRadioButton)->addComponent_1($this->sequenceJRadioButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_0()));
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(100, 0));
        $this->keyActionJButton->setText_1('Edit');
        $this->keyActionJButton->addActionListener_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9())->jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9_1($this));
        $this->jLabel1->setText_1('Key:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 49, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->keyActionJButton)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_1($this->keyActionJButton)));
    }
    public function prependText_1($integer) {
        if (($integer !== null)) {
            $newKey = (('&#' . \JR::s(\JN::toString_0($integer))) . ';');
            $this->textJTextField->setText_1((\JR::s($newKey) . \JR::s($this->textJTextField->getText_0())));
        }
    }
    public function keyIntegerJComboBoxActionPerformed_1($evt) {
        $this->keyIntegerJComboBox->getSelectedIndex_0();
        $this->keyNameJComboBox->setSelectedIndex_1($this->keyIntegerJComboBox->getSelectedIndex_0());
    }
    public function sequenceJRadioButtonActionPerformed_1($evt) {
        if ($this->sequenceJRadioButton->isSelected_0()) {
            $this->delayJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE);
            $this->simultaneousJRadioButton->setSelected_1(false);
        }
    }
    public function simultaneousJRadioButtonActionPerformed_1($evt) {
        if ($this->simultaneousJRadioButton->isSelected_0()) {
            $this->delayJTextField->setText_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
            $this->sequenceJRadioButton->setSelected_1(false);
        }
    }
    public function keyNameJComboBoxActionPerformed_1($evt) {
        $integer = $this->getSelectedKey_0();
        $this->prependText_1($integer);
        $this->keyIntegerJComboBox->setSelectedIndex_1($this->keyNameJComboBox->getSelectedIndex_0());
    }
    public function okJButtonActionPerformed_1($evt) {
        try {
            $this->update_0();
            $this->getKeyActionJDialog_0()->setVisible_1(false);
        } catch (\Throwable $jxN78995) {
            $jcN78995 = \JR::caught($jxN78995);
            if (($jcN78995 instanceof \java\lang\Exception)) {
                $e = $jcN78995;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'okButtonActionPerformed', $e);
            } else {
                throw $jxN78995;
            }
        }
    }
    public function keyActionJButtonActionPerformed_1($evt) {
        $this->getKeyActionJDialog_0()->setVisible_1(true);
    }
    public function normalJRadioButtonActionPerformed_1($evt) {
        if ($this->normalJRadioButton->isSelected_0()) {
            $this->keyActionScriptInputInterface->setNormal_0();
            $this->pressJRadioButton->setSelected_1(false);
            $this->releaseJRadioButton->setSelected_1(false);
        }
    }
    public function releaseJRadioButtonActionPerformed_1($evt) {
        if ($this->releaseJRadioButton->isSelected_0()) {
            $this->keyActionScriptInputInterface->setRelease_1(true);
            $this->keyActionScriptInputInterface->setPress_1(false);
            $this->pressJRadioButton->setSelected_1(false);
            $this->normalJRadioButton->setSelected_1(false);
        }
    }
    public function pressJRadioButtonActionPerformed_1($evt) {
        if ($this->pressJRadioButton->isSelected_0()) {
            $this->keyActionScriptInputInterface->setPress_1(true);
            $this->keyActionScriptInputInterface->setRelease_1(false);
            $this->releaseJRadioButton->setSelected_1(false);
            $this->normalJRadioButton->setSelected_1(false);
        }
    }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->keyNameJComboBoxActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->pressJRadioButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->releaseJRadioButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->normalJRadioButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->simultaneousJRadioButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->sequenceJRadioButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okJButtonActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->keyIntegerJComboBoxActionPerformed_1($evt);
        }
}

class KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9 = false;

    public static function jclinit() {
        if (self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9) {
            return;
        }
        self::$jci_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9 = true;
    }

    public function initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9() {
        return $this;
    }
        public function jinit_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->keyActionJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_5::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_6::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_7::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_8::jclinit();
\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInputJPanel_KeyboardActionScriptInputJPanel_Anon_initComponents_9::jclinit();

