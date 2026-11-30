<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions;

class GenericProfileActionsJPanel extends \javax\swing\JPanel {
    public $logUtil = null;
    public $commonStrings = null;
    public $genericProfileActions = null;
    public $genericProfileActionJPanel = null;
    public $blankGenericProfileActionJPanel = null;
    public $deleteActionJButton = null;
    public $genericProfileActionsJList = null;
    public $genericProfileActionsJPanel = null;
    public $genericProfileActionsJScrollPane = null;
    public $newActionJButton = null;
    public $newProfileActionJDialog = null;
    public $newProfileActionJLabel = null;
    public $newProfileActionJTextField = null;
    public $okNewProfileActionJButton = null;
    public $saveJButton = null;
    public static $jci_GenericProfileActionsJPanel = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel = true;
    }

    public function initFields_GenericProfileActionsJPanel() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfileActionsJPanel_0() {
        $this->jinit_JPanel_0();
        $this->initFields_GenericProfileActionsJPanel();
        $this->initComponents_0();
        return $this;
    }
    public function initComponents_0() {
        $this->newProfileActionJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->newProfileActionJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->okNewProfileActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->newProfileActionJTextField = (new \javax\swing\JTextField())->jinit_JTextField_0();
        $this->genericProfileActionsJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->genericProfileActionsJScrollPane = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->genericProfileActionsJList = (new \javax\swing\JList())->jinit_JList_0();
        $this->newActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->deleteActionJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->saveJButton = (new \javax\swing\JButton())->jinit_JButton_0();
        $this->blankGenericProfileActionJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->newProfileActionJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(250, 150));
        $this->newProfileActionJDialog->setResizable_1(false);
        $this->newProfileActionJLabel->setText_1('New Action Name');
        $this->okNewProfileActionJButton->setText_1('Ok');
        $this->okNewProfileActionJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1())->jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1_1($this));
        $newProfileActionJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->newProfileActionJDialog->getContentPane_0());
        $this->newProfileActionJDialog->getContentPane_0()->setLayout_1($newProfileActionJDialogLayout);
        $newProfileActionJDialogLayout->setHorizontalGroup_1($newProfileActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($newProfileActionJDialogLayout->createSequentialGroup_0()->addGroup_1($newProfileActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($newProfileActionJDialogLayout->createSequentialGroup_0()->addGap_3(93, 93, 93)->addComponent_1($this->okNewProfileActionJButton))->addGroup_1($newProfileActionJDialogLayout->createSequentialGroup_0()->addGap_3(75, 75, 75)->addComponent_1($this->newProfileActionJLabel))->addGroup_1($newProfileActionJDialogLayout->createSequentialGroup_0()->addGap_3(29, 29, 29)->addComponent_4($this->newProfileActionJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, 178, \javax\swing\GroupLayout::$PREFERRED_SIZE)))->addContainerGap_2(34, \java\lang\Short::$MAX_VALUE)));
        $newProfileActionJDialogLayout->setVerticalGroup_1($newProfileActionJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_2(\javax\swing\GroupLayout::$Alignment->TRAILING, $newProfileActionJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->newProfileActionJLabel)->addGap_3(21, 21, 21)->addComponent_4($this->newProfileActionJTextField, \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_3(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED, 20, \java\lang\Short::$MAX_VALUE)->addComponent_1($this->okNewProfileActionJButton)->addContainerGap_0()));
        $this->genericProfileActionsJPanel->setPreferredSize_1((new \java\awt\Dimension())->jinit_Dimension_2(10000, 10000));
        $this->genericProfileActionsJList->addListSelectionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2())->jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2_1($this));
        $this->genericProfileActionsJScrollPane->setViewportView_1($this->genericProfileActionsJList);
        $this->newActionJButton->setText_1('New');
        $this->newActionJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3())->jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3_1($this));
        $this->deleteActionJButton->setText_1('Delete');
        $this->deleteActionJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4())->jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4_1($this));
        $this->saveJButton->setText_1('Save');
        $this->saveJButton->addActionListener_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5())->jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5_1($this));
        $this->blankGenericProfileActionJPanel->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(500, 300));
        $blankGenericProfileActionJPanelLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->blankGenericProfileActionJPanel);
        $this->blankGenericProfileActionJPanel->setLayout_1($blankGenericProfileActionJPanelLayout);
        $blankGenericProfileActionJPanelLayout->setHorizontalGroup_1($blankGenericProfileActionJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 500, \java\lang\Short::$MAX_VALUE));
        $blankGenericProfileActionJPanelLayout->setVerticalGroup_1($blankGenericProfileActionJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 296, \java\lang\Short::$MAX_VALUE));
        $genericProfileActionsJPanelLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->genericProfileActionsJPanel);
        $this->genericProfileActionsJPanel->setLayout_1($genericProfileActionsJPanelLayout);
        $genericProfileActionsJPanelLayout->setHorizontalGroup_1($genericProfileActionsJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($genericProfileActionsJPanelLayout->createSequentialGroup_0()->addComponent_4($this->genericProfileActionsJScrollPane, \javax\swing\GroupLayout::$PREFERRED_SIZE, 95, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_4($this->blankGenericProfileActionJPanel, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE))->addGroup_1($genericProfileActionsJPanelLayout->createSequentialGroup_0()->addComponent_1($this->newActionJButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->deleteActionJButton)->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addComponent_1($this->saveJButton)->addContainerGap_0()));
        $genericProfileActionsJPanelLayout->setVerticalGroup_1($genericProfileActionsJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($genericProfileActionsJPanelLayout->createSequentialGroup_0()->addGroup_1($genericProfileActionsJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->BASELINE)->addComponent_1($this->newActionJButton)->addComponent_1($this->deleteActionJButton)->addComponent_1($this->saveJButton))->addPreferredGap_1(\javax\swing\LayoutStyle::$ComponentPlacement->RELATED)->addGroup_1($genericProfileActionsJPanelLayout->createParallelGroup_2(\javax\swing\GroupLayout::$Alignment->LEADING, false)->addComponent_4($this->blankGenericProfileActionJPanel, 0, 296, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->genericProfileActionsJScrollPane, \javax\swing\GroupLayout::$DEFAULT_SIZE, 296, \java\lang\Short::$MAX_VALUE))->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this);
        $this->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($layout->createSequentialGroup_0()->addComponent_4($this->genericProfileActionsJPanel, \javax\swing\GroupLayout::$PREFERRED_SIZE, 596, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_4($this->genericProfileActionsJPanel, \javax\swing\GroupLayout::$PREFERRED_SIZE, 336, \javax\swing\GroupLayout::$PREFERRED_SIZE));
    }
    public function setModel_0() {
        $defaultListModelHelper = $this->getGenericProfileActions_0()->getDefaultListModelHelper_0();
        if (($defaultListModelHelper->getListModel_0()->getSize_0() > 0)) {
            $this->genericProfileActionsJList->setModel_1($defaultListModelHelper->getListModel_0());
        }
    }
    public function saveJButtonActionPerformed_1($evt) {
        try {
            $this->getGenericProfileActions_0()->save_0();
        } catch (\Throwable $jxN73803) {
            $jcN73803 = \JR::caught($jxN73803);
            if (($jcN73803 instanceof \java\lang\Exception)) {
                $e = $jcN73803;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'saveJButtonActionPerformed', $e);
            } else {
                throw $jxN73803;
            }
        }
    }
    public function updateProfileActionUI_1($profileActionNameString) {
        $this->blankGenericProfileActionJPanel->removeAll_0();
        if (($profileActionNameString !== null)) {
            $genericProfileAction = $this->getGenericProfileActions_0()->getAction_1($profileActionNameString);
            $this->setGenericProfileActionJPanel_1((new \org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionJPanel())->jinit_GenericProfileActionJPanel_0());
            $this->getGenericProfileActionJPanel_0()->setGenericProfileAction_1($genericProfileAction);
            $this->getGenericProfileActionJPanel_0()->updateProfileActionUI_0();
            $layout = $this->blankGenericProfileActionJPanel->getLayout_0();
            $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 395, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->getGenericProfileActionJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
            $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 256, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->getGenericProfileActionJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
            $this->logUtil->putF_3('Setting Configuration Profile Actions JPanel', $this, 'genericProfileActionsJListValueChanged');
        }
    }
    public function genericProfileActionsJListValueChanged_1($evt) {
        try {
            $profileActionNameString = $this->genericProfileActionsJList->getSelectedValue_0();
            $this->updateProfileActionUI_1($profileActionNameString);
        } catch (\Throwable $jxN74673) {
            $jcN74673 = \JR::caught($jxN74673);
            if (($jcN74673 instanceof \java\lang\Exception)) {
                $e = $jcN74673;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'genericProfileActionsJListValueChanged', $e);
            } else {
                throw $jxN74673;
            }
        }
    }
    public function okNewProfileActionJButtonActionPerformed_1($evt) {
        try {
            $newActionName = $this->newProfileActionJTextField->getText_0();
            $this->getGenericProfileActions_0()->add_1($newActionName);
            $this->setModel_0();
            $this->genericProfileActionsJList->setSelectedValue_2($newActionName, true);
            $this->newProfileActionJDialog->setVisible_1(false);
            $this->updateProfileActionUI_1($newActionName);
        } catch (\Throwable $jxN74923) {
            $jcN74923 = \JR::caught($jxN74923);
            if (($jcN74923 instanceof \java\lang\Exception)) {
                $e = $jcN74923;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'okNewProfileActionJButtonActionPerformed', $e);
            } else {
                throw $jxN74923;
            }
        }
    }
    public function deleteActionJButtonActionPerformed_1($evt) {
        try {
            $anyType = $this->genericProfileActionsJList->getSelectedValues_0();
            $index = 0;
            for (; ($index < \count($anyType)); $index = \JR::i32($index + 1)) {
                $nextSelectedValueString = $anyType[$index];
                $this->getGenericProfileActions_0()->remove_1($nextSelectedValueString);
            }
            $this->selectFirstElement_0();
        } catch (\Throwable $jxN75282) {
            $jcN75282 = \JR::caught($jxN75282);
            if (($jcN75282 instanceof \java\lang\Exception)) {
                $e = $jcN75282;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'deleteActionJButtonActionPerformed', $e);
            } else {
                throw $jxN75282;
            }
        }
    }
    public function selectFirstElement_0() {
        $this->setModel_0();
        if (($this->genericProfileActionsJList->getModel_0()->getSize_0() > 0)) {
            $this->genericProfileActionsJList->setSelectedValue_2($this->genericProfileActionsJList->getModel_0()->getElementAt_1(0), true);
            $this->updateProfileActionUI_1($this->genericProfileActionsJList->getModel_0()->getElementAt_1(0));
        } else {
            $this->blankGenericProfileActionJPanel->removeAll_0();
            $this->blankGenericProfileActionJPanel->repaint_0();
        }
    }
    public function getGenericProfileActionJPanel_0() {
        return $this->genericProfileActionJPanel;
    }
    public function setGenericProfileActionJPanel_1($genericProfileActionJPanel) {
        $this->genericProfileActionJPanel = $genericProfileActionJPanel;
    }
    public function getGenericProfileActions_0() {
        return $this->genericProfileActions;
    }
    public function setGenericProfileActions_1($genericProfileActions) {
        $this->genericProfileActions = $genericProfileActions;
    }
    public function newActionJButtonActionPerformed_1($evt) {
        $this->newProfileActionJDialog->setVisible_1(true);
    }
}

class GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1 = true;
    }

    public function initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->okNewProfileActionJButtonActionPerformed_1($evt);
        }
}

class GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2 extends \java\lang\Object_ implements \javax\swing\event\ListSelectionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2 = true;
    }

    public function initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function valueChanged_1($evt) {
            $this->jouter->genericProfileActionsJListValueChanged_1($evt);
        }
}

class GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3 = true;
    }

    public function initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->newActionJButtonActionPerformed_1($evt);
        }
}

class GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4 = true;
    }

    public function initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->deleteActionJButtonActionPerformed_1($evt);
        }
}

class GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5) {
            return;
        }
        self::$jci_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5 = true;
    }

    public function initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->saveJButtonActionPerformed_1($evt);
        }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_3::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_4::jclinit();
\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionsJPanel_GenericProfileActionsJPanel_Anon_initComponents_5::jclinit();

