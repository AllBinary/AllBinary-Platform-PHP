<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\configuration;

class BlankModuleConfigurationJPanel extends \javax\swing\JPanel {
    public $jLabel1 = null;
    public static $jci_BlankModuleConfigurationJPanel = false;

    public static function jclinit() {
        if (self::$jci_BlankModuleConfigurationJPanel) {
            return;
        }
        self::$jci_BlankModuleConfigurationJPanel = true;
    }

    public function initFields_BlankModuleConfigurationJPanel() {
        return $this;
    }
    public function jinit_BlankModuleConfigurationJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_BlankModuleConfigurationJPanel();
        $this->initComponents_0();
        return $this;
    }
    public function initComponents_0() {
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jLabel1->setText_1('No Configuration Available');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $layout->createSequentialGroup_0()->addContainerGap_2(231, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->jLabel1)->addGap_3(225, 225, 225)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->jLabel1)->addContainerGap_2(362, \java\lang\Short::$MAX_VALUE)));
    }
}

\org\allbinary\input\automation\module\configuration\BlankModuleConfigurationJPanel::jclinit();

