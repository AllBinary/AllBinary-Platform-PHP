<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\dialog;

class RotateJDialog extends \javax\swing\JDialog {
    public $logUtil = null;
    public $hashMap = null;
    public $angleIncrementJTextField = null;
    public $jButton1 = null;
    public $jLabel1 = null;
    public $jLabel2 = null;
    public $jPanel1 = null;
    public $totalRotationJTextField = null;
    public static $jci_RotateJDialog = false;

    public static function jclinit() {
        if (self::$jci_RotateJDialog) {
            return;
        }
        self::$jci_RotateJDialog = true;
    }

    public function initFields_RotateJDialog() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $this;
    }
    public function jinit_RotateJDialog_2($parent, $modal) {
        $this->jinit_JDialog_2($parent, $modal);
        $this->initFields_RotateJDialog();
        $this->initComponents_0();
        return $this;
    }
    public function initComponents_0() {
        $this->angleIncrementJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel1 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->totalRotationJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->jLabel2 = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->jPanel1 = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jButton1 = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->setDefaultCloseOperation_1(\javax\swing\WindowConstants::$DISPOSE_ON_CLOSE);
        $this->angleIncrementJTextField->setText_1('36');
        $this->jLabel1->setText_1('Angle Increment:');
        $this->totalRotationJTextField->setText_1('360');
        $this->jLabel2->setText_1('Total Angular Rotation:');
        $this->jButton1->setText_1('OK');
        $this->jButton1->addActionListener_1((new \org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_initComponents_1())->jinit_RotateJDialog_RotateJDialog_Anon_initComponents_1_1($this));
        $jPanel1Layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->jPanel1);
        $this->jPanel1->setLayout_1($jPanel1Layout);
        $jPanel1Layout->setHorizontalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($jPanel1Layout->createSequentialGroup_0()->addGap_3(62, 62, 62)->addComponent_1($this->jButton1)->addContainerGap_2(62, \java\lang\Short::$MAX_VALUE)));
        $jPanel1Layout->setVerticalGroup_1($jPanel1Layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_1($this->jButton1));
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->getContentPane_0());
        $this->getContentPane_0()->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->TRAILING)->addComponent_1($this->jLabel1)->addComponent_1($this->jLabel2))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->UNRELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_5($this->totalRotationJTextField, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 31, \java\lang\Short::$MAX_VALUE)->addComponent_5($this->angleIncrementJTextField, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$PREFERRED_SIZE, 31, \javax\swing\GroupLayout::$PREFERRED_SIZE))->addContainerGap_0())->addComponent_5($this->jPanel1, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addContainerGap_0()->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_4($this->angleIncrementJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel1))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_4($this->totalRotationJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addComponent_1($this->jLabel2))->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 16, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->jPanel1, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_0()));
        $this->pack_0();
    }
    public function jButton1ActionPerformed_1($evt) {
        try {
            $this->hashMap->put_2(\java\lang\Integer::valueOf_1(0), \java\lang\Integer::valueOf_1($this->angleIncrementJTextField->getText_0()));
            $this->hashMap->put_2(\java\lang\Integer::valueOf_1(1), \java\lang\Integer::valueOf_1($this->totalRotationJTextField->getText_0()));
            ($this->getParent_0())->onHashMap_1($this->hashMap);
            $this->setVisible_1(false);
        } catch (\Throwable $jxN78989) {
            $jcN78989 = \JR::caught($jxN78989);
            if (($jcN78989 instanceof \java\lang\Exception)) {
                $e = $jcN78989;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->EXCEPTION, $this, 'jButton1ActionPerformed');
            } else {
                throw $jxN78989;
            }
        }
    }
    public static function main_1($args) {
        \java\awt\EventQueue::invokeLater_1((new \org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_main_1())->jinit_RotateJDialog_RotateJDialog_Anon_main_1_0());
    }
}

class RotateJDialog_RotateJDialog_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_RotateJDialog_RotateJDialog_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_RotateJDialog_RotateJDialog_Anon_initComponents_1) {
            return;
        }
        self::$jci_RotateJDialog_RotateJDialog_Anon_initComponents_1 = true;
    }

    public function initFields_RotateJDialog_RotateJDialog_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_RotateJDialog_RotateJDialog_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_RotateJDialog_RotateJDialog_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jButton1ActionPerformed_1($evt);
        }
}

class RotateJDialog_RotateJDialog_Anon_main_1 extends \org\allbinary\thread\ARunnable {
    public static $jci_RotateJDialog_RotateJDialog_Anon_main_1 = false;

    public static function jclinit() {
        if (self::$jci_RotateJDialog_RotateJDialog_Anon_main_1) {
            return;
        }
        self::$jci_RotateJDialog_RotateJDialog_Anon_main_1 = true;
    }

    public function initFields_RotateJDialog_RotateJDialog_Anon_main_1() {
        return $this;
    }
        public function jinit_RotateJDialog_RotateJDialog_Anon_main_1_0() {
            $this->jinit_ARunnable_0();
            $this->initFields_RotateJDialog_RotateJDialog_Anon_main_1();
            return $this;
        }
        public function run_0() {
            $dialog = (new \org\allbinary\graphics\j2me\dialog\RotateJDialog())->jinit_RotateJDialog_2((new \javax\swing\JFrame())->jinit_JFrame_0(), true);
            $dialog->addWindowListener_1((new \org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1())->jinit_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1_0());
            $dialog->setVisible_1(true);
        }
}

class RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1 extends \java\awt\event\WindowAdapter {
    public static $jci_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1 = false;

    public static function jclinit() {
        if (self::$jci_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1) {
            return;
        }
        self::$jci_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1 = true;
    }

    public function initFields_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1() {
        return $this;
    }
            public function jinit_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1_0() {
                $this->jinit_WindowAdapter_0();
                $this->initFields_RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1();
                return $this;
            }
            public function windowClosing_1($e) {
                \java\lang\System::exit_1(0);
            }
}

\org\allbinary\graphics\j2me\dialog\RotateJDialog::jclinit();
\org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_initComponents_1::jclinit();
\org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_main_1::jclinit();
\org\allbinary\graphics\j2me\dialog\RotateJDialog_RotateJDialog_Anon_main_1_RotateJDialog_Anon_main_1_Anon_run_1::jclinit();

