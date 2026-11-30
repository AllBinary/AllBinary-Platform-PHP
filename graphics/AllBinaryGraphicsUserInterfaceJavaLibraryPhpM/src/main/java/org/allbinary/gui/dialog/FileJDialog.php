<?php
// Generated Code Do Not Modify
namespace org\allbinary\gui\dialog;

class FileJDialog extends \javax\swing\JDialog {
    public $logUtil = null;
    public $finishedListenerInterface = null;
    public $jFileChooser1 = null;
    public static $jci_FileJDialog = false;

    public static function jclinit() {
        if (self::$jci_FileJDialog) {
            return;
        }
        self::$jci_FileJDialog = true;
    }

    public function initFields_FileJDialog() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_FileJDialog_0() {
        $this->jinit_JDialog_0();
        $this->initFields_FileJDialog();
        $this->initComponents_0();
        $this->getJFileChooser1_0()->setMultiSelectionEnabled_1(true);
        return $this;
    }
    public function jinit_FileJDialog_2($parent, $modal) {
        $this->jinit_JDialog_2($parent, $modal);
        $this->initFields_FileJDialog();
        $this->initComponents_0();
        $this->getJFileChooser1_0()->setMultiSelectionEnabled_1(true);
        return $this;
    }
    public function addFinishedListener_1($finishedListenerInterface) {
        $this->finishedListenerInterface = $finishedListenerInterface;
    }
    public function initComponents_0() {
        $this->jFileChooser1 = (new \javax\swing\JFileChooser())->jinit_JFileChooser_0();
        $this->setDefaultCloseOperation_1(\javax\swing\WindowConstants::$DISPOSE_ON_CLOSE);
        $this->jFileChooser1->addActionListener_1((new \org\allbinary\gui\dialog\FileJDialog_FileJDialog_Anon_initComponents_1())->jinit_FileJDialog_FileJDialog_Anon_initComponents_1_1($this));
        $layout = (new \org\allbinary\gui\dialog\GroupLayout())->jinit_GroupLayout_1($this->getContentPane_0());
        $this->getContentPane_0()->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->LEADING)->add_2(\org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->TRAILING, $layout->createSequentialGroup_0()->addContainerGap_2(\org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)->add_4($this->jFileChooser1, \org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, \org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addContainerGap_0()));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->LEADING)->add_1($layout->createSequentialGroup_0()->addContainerGap_0()->add_4($this->jFileChooser1, \org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE, 357, \org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->PREFERRED_SIZE)->addContainerGap_2(\org\allbinary\gui\dialog\org::$jdesktop->layout->GroupLayout->DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $this->pack_0();
    }
    public function jFileChooser1ActionPerformed_1($evt) {
        $this->logUtil->putF_3(('Starting Action Command: ' . \JR::str($evt->getActionCommand_0())), $this, 'ActionPerformed');
        $files = $this->getJFileChooser1_0()->getSelectedFiles_0();
        if ((\JR::same($evt->getActionCommand_0(), $this->getJFileChooser1_0()->CANCEL_SELECTION))) {
            $this->setVisible_1(false);
        }
        if ((\JR::same($evt->getActionCommand_0(), $this->getJFileChooser1_0()->APPROVE_SELECTION))) {
            if ((($files !== null) && (\count($files) > 0))) {
                $this->finishedListenerInterface->onFiles_1($files);
            }
        }
    }
    public static function main_1($args) {
        \java\awt\EventQueue::invokeLater_1((new \org\allbinary\gui\dialog\FileJDialog_FileJDialog_Anon_main_1())->jinit_FileJDialog_FileJDialog_Anon_main_1_0());
    }
    public function getJFileChooser1_0() {
        return $this->jFileChooser1;
    }
    public function setJFileChooser1_1($jFileChooser1) {
        $this->jFileChooser1 = $jFileChooser1;
    }
}

class FileJDialog_FileJDialog_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_FileJDialog_FileJDialog_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_FileJDialog_FileJDialog_Anon_initComponents_1) {
            return;
        }
        self::$jci_FileJDialog_FileJDialog_Anon_initComponents_1 = true;
    }

    public function initFields_FileJDialog_FileJDialog_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_FileJDialog_FileJDialog_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_FileJDialog_FileJDialog_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->jFileChooser1ActionPerformed_1($evt);
        }
}

class FileJDialog_FileJDialog_Anon_main_1 extends \org\allbinary\thread\ARunnable {
    public static $jci_FileJDialog_FileJDialog_Anon_main_1 = false;

    public static function jclinit() {
        if (self::$jci_FileJDialog_FileJDialog_Anon_main_1) {
            return;
        }
        self::$jci_FileJDialog_FileJDialog_Anon_main_1 = true;
    }

    public function initFields_FileJDialog_FileJDialog_Anon_main_1() {
        return $this;
    }
        public function jinit_FileJDialog_FileJDialog_Anon_main_1_0() {
            $this->jinit_ARunnable_0();
            $this->initFields_FileJDialog_FileJDialog_Anon_main_1();
            return $this;
        }
        public function run_0() {
            (new \org\allbinary\gui\dialog\FileJDialog())->jinit_FileJDialog_2((new \javax\swing\JFrame())->jinit_JFrame_0(), true)->setVisible_1(true);
        }
}

\org\allbinary\gui\dialog\FileJDialog::jclinit();
\org\allbinary\gui\dialog\FileJDialog_FileJDialog_Anon_initComponents_1::jclinit();
\org\allbinary\gui\dialog\FileJDialog_FileJDialog_Anon_main_1::jclinit();

