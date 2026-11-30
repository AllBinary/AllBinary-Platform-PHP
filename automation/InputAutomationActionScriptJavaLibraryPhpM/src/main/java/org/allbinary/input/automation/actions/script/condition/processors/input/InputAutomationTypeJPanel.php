<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class InputAutomationTypeJPanel extends \javax\swing\JPanel {
    public $inputAutomationTypeJComboBox = null;
    public $jLabel1 = null;
    public static $jci_InputAutomationTypeJPanel = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationTypeJPanel) {
            return;
        }
        self::$jci_InputAutomationTypeJPanel = true;
    }

    public function initFields_InputAutomationTypeJPanel() {
        return $this;
    }
    public function jinit_InputAutomationTypeJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_InputAutomationTypeJPanel();
        $this->initComponents_0();
        return $this;
    }
    public function getInputAutomationTypeJComboBox_0() {
        return $this->inputAutomationTypeJComboBox;
    }
    public function setInputAutomationTypeJComboBox_1($inputAutomationTypeJComboBox) {
        $this->inputAutomationTypeJComboBox = $inputAutomationTypeJComboBox;
    }
    public function initComponents_0() {
        $this->inputAutomationTypeJComboBox = (new \javax\swing\JComboBox())->jinit_JComboBox_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->inputAutomationTypeJComboBox->setModel_1((new \javax\swing\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_1(\JR::arr(['DirectX', 'DirectX 8', 'Low Level', 'Java Robot'])));
        $this->jLabel1->setText_1('Input Type:');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_1($this->jLabel1)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->inputAutomationTypeJComboBox, 0, 98, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->jLabel1)->addComponent_4($this->inputAutomationTypeJComboBox, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)));
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\InputAutomationTypeJPanel::jclinit();

