<?php
// Generated Code Do Not Modify
namespace org\allbinary\gui\dialog;

class BasicTextJDialog extends \javax\swing\JDialog {
    public $closeListenerInterface = null;
    public $jButton1 = null;
    public $textJLabel = null;
    public static $jci_BasicTextJDialog = false;

    public static function jclinit() {
        if (self::$jci_BasicTextJDialog) {
            return;
        }
        self::$jci_BasicTextJDialog = true;
    }

    public function initFields_BasicTextJDialog() {
        return $this;
    }
    public function jinit_BasicTextJDialog_3($parent, $modal, $text) {
        $this->jinit_JDialog_2($parent, $modal);
        $this->initFields_BasicTextJDialog();
        $this->initComponents_0();
        $this->setText_1($text);
        return $this;
    }
    public function setText_1($text) {
        $this->textJLabel->setText_1($text);
    }
    public function addCloseListener_1($closeListenerInterface) {
        $this->closeListenerInterface = $closeListenerInterface;
    }
    public function jinit_BasicTextJDialog_1($text) {
        $this->jinit_JDialog_0();
        $this->initFields_BasicTextJDialog();
        $this->initComponents_0();
        $this->textJLabel->setText_1($text);
        return $this;
    }
    public function initComponents_0() {
        $this->jButton1 = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->textJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->setDefaultCloseOperation_1(\javax\swing\WindowConstants::$DISPOSE_ON_CLOSE);
        $this->jButton1->setText_1('OK');
        $this->jButton1->addActionListener_1((new \org\allbinary\gui\dialog\BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1())->jinit_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1_1($this));
        $this->textJLabel->setText_1('No Text Set');
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->getContentPane_0());
        $this->getContentPane_0()->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addGap_3(80, 80, 80)->addComponent_1($this->jButton1))->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addComponent_4($this->textJLabel, \javax\swing\GroupLayout::$DEFAULT_SIZE, 184, \java\lang\Short::$MAX_VALUE)))->addContainerGap_0()));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addGap_3(20, 20, 20)->addComponent_4($this->textJLabel, \javax\swing\GroupLayout::$PREFERRED_SIZE, 20, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addGap_3(30, 30, 30)->addComponent_1($this->jButton1)));
        $this->pack_0();
    }
    public function jButton1ActionPerformed_1($evt) {
        $this->setVisible_1(false);
        if (($this->closeListenerInterface !== null)) {
            $this->closeListenerInterface->onClose_0();
        }
    }
    public static function main_1($args) {
        \java\awt\EventQueue::invokeLater_1((new \org\allbinary\gui\dialog\BasicTextJDialog_BasicTextJDialog_Anon_main_1())->jinit_BasicTextJDialog_BasicTextJDialog_Anon_main_1_0());
    }
}

class BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1) {
            return;
        }
        self::$jci_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1 = true;
    }

    public function initFields_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jButton1ActionPerformed_1($evt);
        }
}

class BasicTextJDialog_BasicTextJDialog_Anon_main_1 extends \org\allbinary\thread\ARunnable {
    public static $jci_BasicTextJDialog_BasicTextJDialog_Anon_main_1 = false;

    public static function jclinit() {
        if (self::$jci_BasicTextJDialog_BasicTextJDialog_Anon_main_1) {
            return;
        }
        self::$jci_BasicTextJDialog_BasicTextJDialog_Anon_main_1 = true;
    }

    public function initFields_BasicTextJDialog_BasicTextJDialog_Anon_main_1() {
        return $this;
    }
        public function jinit_BasicTextJDialog_BasicTextJDialog_Anon_main_1_0() {
            $this->jinit_ARunnable_0();
            $this->initFields_BasicTextJDialog_BasicTextJDialog_Anon_main_1();
            return $this;
        }
        public function run_0() {
            (new \org\allbinary\gui\dialog\BasicTextJDialog())->jinit_BasicTextJDialog_3((new \javax\swing\JFrame())->jinit_JFrame_0(), true, 'Test')->setVisible_1(true);
        }
}

\org\allbinary\gui\dialog\BasicTextJDialog::jclinit();
\org\allbinary\gui\dialog\BasicTextJDialog_BasicTextJDialog_Anon_initComponents_1::jclinit();
\org\allbinary\gui\dialog\BasicTextJDialog_BasicTextJDialog_Anon_main_1::jclinit();

