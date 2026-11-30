<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation;

class InputAutomationJFrame extends \javax\swing\JFrame implements \bundle\input\automation\module\configuration\InputAutomationConfigurationModuleChangeListener, \bundle\input\automation\robot\InputAutomationRobotChangeListener, \javax\help\event\HelpSetListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputAutomationModuleConfigurations = null;
    public $inputAutomationModuleFactory = null;
    public $inputAutomationModuleInterface = null;
    public $runnableInterface = null;
    public $thread = null;
    public $helpSet = null;
    public $uri = null;
    public $aboutJMenuItem = null;
    public $automationModuleConfigurationJPanel = null;
    public $gameRobotJTabbedPane = null;
    public $helpJMenuItem = null;
    public $inputAutomationModuleJList = null;
    public $inputAutomationModuleJPanel = null;
    public $jScrollPane1 = null;
    public $mainJMenuBar = null;
    public $modulesJMenuItem = null;
    public $noModuleSelectedJDialog = null;
    public $noModuleSelectedJLabel = null;
    public $optionsJMenu = null;
    public $processingJMenu = null;
    public $startJMenuItem = null;
    public $stopJMenuItem = null;
    public $stopOnFocusJCheckBoxMenuItem = null;
    public $subscriptionJMenuItem = null;
    public $toolsJMenu = null;
    public $updatesJMenuItem = null;
    public static $jci_InputAutomationJFrame = false;
    public static $INPUTAUTOMATION_JFRAME = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame) {
            return;
        }
        self::$jci_InputAutomationJFrame = true;
    }

    public function initFields_InputAutomationJFrame() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->inputAutomationModuleConfigurations = (new \org\allbinary\input\automation\module\configuration\InputAutomationModuleConfigurations())->jinit_InputAutomationModuleConfigurations_0();
        $this->uri = (new \java\net\URI())->jinit_URI_1('http://geocities.com/allbinary/');
        return $this;
    }
    public function jinit_InputAutomationJFrame_0() {
        $this->jinit_JFrame_0();
        $this->initFields_InputAutomationJFrame();
        $this->initComponents_0();
        $url = \JR::getClass($this)->getResource_1('/help/Help.hs');
        $this->logUtil->putF_3(('URL: ' . \JR::str($url)), $this, $this->commonStrings->CONSTRUCTOR);
        $this->helpSet = \org\allbinary\logic\java\help\JavaHelpUtil::getInstance_0()->getHelpSet_1($url);
        $url = \JR::getClass($this)->getResource_1('/resources/allbinaryicon8bit.jpg');
        $imageIcon = (new \javax\swing\ImageIcon())->jinit_ImageIcon_1($url);
        $this->setIconImage_1($imageIcon->getImage_0());
        $this->init_0();
        return $this;
    }
    public function helpSetAdded_1($helpSetEvent) {
        $this->helpSet->add_1($helpSetEvent->getHelpSet_0());
    }
    public function helpSetRemoved_1($helpSetEvent) {
        $this->helpSet->remove_1($helpSetEvent->getHelpSet_0());
    }
    public function init_0() {
        $inputAutomationConfigurationFactory = \org\allbinary\input\automation\configuration\InputAutomationConfigurationFactory::getInstance_0();
        $inputAutomationConfigurationFactory->init_1(\org\allbinary\logic\system\security\licensing\InputAutomationClientInformationFactory::getInstance_0());
        $inputAutomationModuleConfigurationList = $inputAutomationConfigurationFactory->inputAutomationConfiguration->getInputAutomationModuleConfigurationList_0();
        if (($inputAutomationModuleConfigurationList === null)) {
        } else {
            $this->inputAutomationModuleConfigurations = (new \org\allbinary\input\automation\module\configuration\InputAutomationModuleConfigurations())->jinit_InputAutomationModuleConfigurations_1($inputAutomationModuleConfigurationList);
        }
        $this->inputAutomationModuleFactory = (new \org\allbinary\input\automation\module\InputAutomationModuleFactoryFactory())->jinit_InputAutomationModuleFactoryFactory_2($this->inputAutomationModuleConfigurations, $this);
        ((new \org\allbinary\gui\swing\workers\JListSwingWorker())->jinit_JListSwingWorker_2($this->inputAutomationModuleJList, $this->inputAutomationModuleFactory->getListModel_0()))->execute_0();
        $this->gameRobotJTabbedPane->setEnabledAt_2(1, false);
        $this->gameRobotJTabbedPane->setSelectedIndex_1(0);
    }
    public function initComponents_0() {
        $this->noModuleSelectedJDialog = (new \javax\swing\JDialog())->jinit_JDialog_0();
        $this->noModuleSelectedJLabel = (new \javax\swing\JLabel())->jinit_JLabel_0();
        $this->gameRobotJTabbedPane = (new \javax\swing\JTabbedPane())->jinit_JTabbedPane_0();
        $this->inputAutomationModuleJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->jScrollPane1 = (new \javax\swing\JScrollPane())->jinit_JScrollPane_0();
        $this->inputAutomationModuleJList = (new \javax\swing\JList())->jinit_JList_0();
        $this->automationModuleConfigurationJPanel = (new \javax\swing\JPanel())->jinit_JPanel_0();
        $this->mainJMenuBar = (new \javax\swing\JMenuBar())->jinit_JMenuBar_0();
        $this->processingJMenu = (new \javax\swing\JMenu())->jinit_JMenu_0();
        $this->startJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->stopJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->optionsJMenu = (new \javax\swing\JMenu())->jinit_JMenu_0();
        $this->stopOnFocusJCheckBoxMenuItem = (new \javax\swing\JCheckBoxMenuItem())->jinit_JCheckBoxMenuItem_0();
        $this->toolsJMenu = (new \javax\swing\JMenu())->jinit_JMenu_0();
        $this->helpJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->updatesJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->subscriptionJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->modulesJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->aboutJMenuItem = (new \javax\swing\JMenuItem())->jinit_JMenuItem_0();
        $this->noModuleSelectedJDialog->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(200, 100));
        $this->noModuleSelectedJLabel->setText_1('Please Select A Module');
        $noModuleSelectedJDialogLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->noModuleSelectedJDialog->getContentPane_0());
        $this->noModuleSelectedJDialog->getContentPane_0()->setLayout_1($noModuleSelectedJDialogLayout);
        $noModuleSelectedJDialogLayout->setHorizontalGroup_1($noModuleSelectedJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($noModuleSelectedJDialogLayout->createSequentialGroup_0()->addContainerGap_0()->addComponent_1($this->noModuleSelectedJLabel)->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $noModuleSelectedJDialogLayout->setVerticalGroup_1($noModuleSelectedJDialogLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_5($this->noModuleSelectedJLabel, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 48, \java\lang\Short::$MAX_VALUE));
        $this->setDefaultCloseOperation_1(\javax\swing\WindowConstants::$EXIT_ON_CLOSE);
        $this->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(325, 215));
        $this->setResizable_1(false);
        $this->addWindowFocusListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1_1($this));
        $this->addFocusListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2_1($this));
        $this->gameRobotJTabbedPane->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(320, 200));
        $this->inputAutomationModuleJList->setMinimumSize_1((new \java\awt\Dimension())->jinit_Dimension_2(200, 0));
        $this->inputAutomationModuleJList->addListSelectionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3_1($this));
        $this->jScrollPane1->setViewportView_1($this->inputAutomationModuleJList);
        $inputAutomationModuleJPanelLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->inputAutomationModuleJPanel);
        $this->inputAutomationModuleJPanel->setLayout_1($inputAutomationModuleJPanelLayout);
        $inputAutomationModuleJPanelLayout->setHorizontalGroup_1($inputAutomationModuleJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($inputAutomationModuleJPanelLayout->createSequentialGroup_0()->addComponent_4($this->jScrollPane1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 199, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_2(367, \java\lang\Short::$MAX_VALUE)));
        $inputAutomationModuleJPanelLayout->setVerticalGroup_1($inputAutomationModuleJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGroup_1($inputAutomationModuleJPanelLayout->createSequentialGroup_0()->addComponent_4($this->jScrollPane1, \javax\swing\GroupLayout::$PREFERRED_SIZE, 330, \javax\swing\GroupLayout::$PREFERRED_SIZE)->addContainerGap_2(\javax\swing\GroupLayout::$DEFAULT_SIZE, \java\lang\Short::$MAX_VALUE)));
        $this->gameRobotJTabbedPane->addTab_2('Modules', $this->inputAutomationModuleJPanel);
        $automationModuleConfigurationJPanelLayout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->automationModuleConfigurationJPanel);
        $this->automationModuleConfigurationJPanel->setLayout_1($automationModuleConfigurationJPanelLayout);
        $automationModuleConfigurationJPanelLayout->setHorizontalGroup_1($automationModuleConfigurationJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 566, \java\lang\Short::$MAX_VALUE));
        $automationModuleConfigurationJPanelLayout->setVerticalGroup_1($automationModuleConfigurationJPanelLayout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 334, \java\lang\Short::$MAX_VALUE));
        $this->gameRobotJTabbedPane->addTab_2('Configuration', $this->automationModuleConfigurationJPanel);
        $this->processingJMenu->setText_1('Processing');
        $this->processingJMenu->setToolTipText_1('Set module processing state');
        $this->startJMenuItem->setText_1($this->commonStrings->START);
        $this->startJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4_1($this));
        $this->processingJMenu->add_1($this->startJMenuItem);
        $this->stopJMenuItem->setText_1('Stop');
        $this->stopJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5_1($this));
        $this->processingJMenu->add_1($this->stopJMenuItem);
        $this->mainJMenuBar->add_1($this->processingJMenu);
        $this->optionsJMenu->setText_1('Options');
        $this->optionsJMenu->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6_1($this));
        $this->stopOnFocusJCheckBoxMenuItem->setSelected_1(true);
        $this->stopOnFocusJCheckBoxMenuItem->setEnabled_1(false);
        $this->stopOnFocusJCheckBoxMenuItem->setLabel_1('Stop Module On Focus');
        $this->stopOnFocusJCheckBoxMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7_1($this));
        $this->optionsJMenu->add_1($this->stopOnFocusJCheckBoxMenuItem);
        $this->mainJMenuBar->add_1($this->optionsJMenu);
        $this->toolsJMenu->setText_1('Help');
        $this->helpJMenuItem->setText_1('Help');
        $this->helpJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8_1($this));
        $this->toolsJMenu->add_1($this->helpJMenuItem);
        $this->updatesJMenuItem->setText_1('Updates');
        $this->updatesJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9_1($this));
        $this->toolsJMenu->add_1($this->updatesJMenuItem);
        $this->subscriptionJMenuItem->setText_1('Subscription');
        $this->subscriptionJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10_1($this));
        $this->toolsJMenu->add_1($this->subscriptionJMenuItem);
        $this->modulesJMenuItem->setText_1('Module Manager');
        $this->modulesJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11_1($this));
        $this->toolsJMenu->add_1($this->modulesJMenuItem);
        $this->aboutJMenuItem->setText_1('About');
        $this->aboutJMenuItem->addActionListener_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12_1($this));
        $this->toolsJMenu->add_1($this->aboutJMenuItem);
        $this->mainJMenuBar->add_1($this->toolsJMenu);
        $this->setJMenuBar_1($this->mainJMenuBar);
        $layout = (new \javax\swing\GroupLayout())->jinit_GroupLayout_1($this->getContentPane_0());
        $this->getContentPane_0()->setLayout_1($layout);
        $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_5($this->gameRobotJTabbedPane, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 571, \java\lang\Short::$MAX_VALUE));
        $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addComponent_5($this->gameRobotJTabbedPane, \javax\swing\GroupLayout::$Alignment->TRAILING, \javax\swing\GroupLayout::$DEFAULT_SIZE, 359, \java\lang\Short::$MAX_VALUE));
        $this->pack_0();
    }
    public function subscriptionJMenuItemActionPerformed_1($evt) {
        try {
            \java\awt\Desktop::getDesktop_0()->browse_1($this->uri);
        } catch (\Throwable $jxN90417) {
            $jcN90417 = \JR::caught($jxN90417);
            if (($jcN90417 instanceof \java\lang\Exception)) {
                $e = $jcN90417;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'subscriptionJMenuItemActionPerformed', $e);
            } else {
                throw $jxN90417;
            }
        }
    }
    public function updatesJMenuItemActionPerformed_1($evt) {
        try {
            \java\awt\Desktop::getDesktop_0()->browse_1($this->uri);
        } catch (\Throwable $jxN90629) {
            $jcN90629 = \JR::caught($jxN90629);
            if (($jcN90629 instanceof \java\lang\Exception)) {
                $e = $jcN90629;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updatesJMenuItemActionPerformed', $e);
            } else {
                throw $jxN90629;
            }
        }
    }
    public function aboutJMenuItemActionPerformed_1($evt) {
        $textJDialog = (new \org\allbinary\gui\dialog\BasicTextJDialog())->jinit_BasicTextJDialog_1('Copyright (c) 2002-2007 AllBinary');
        $textJDialog->setVisible_1(true);
        $textJDialog->setLocationRelativeTo_1($this);
    }
    public function modulesJMenuItemActionPerformed_1($evt) {
        try {
            (new \org\allbinary\input\automation\osgi\DesktopBundle())->jinit_DesktopBundle_0()->start_0();
        } catch (\Throwable $jxN91008) {
            $jcN91008 = \JR::caught($jxN91008);
            if (($jcN91008 instanceof \java\lang\Exception)) {
                $e = $jcN91008;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'modulesJMenuItemActionPerformed', $e);
            } else {
                throw $jxN91008;
            }
        }
    }
    public function helpJMenuItemActionPerformed_1($evt) {
        \org\allbinary\logic\java\help\JavaHelpUtil::getInstance_0()->show_1($this->helpSet);
    }
    public function stopOnFocusJCheckBoxMenuItemActionPerformed_1($evt) {
    }
    public function optionsJMenuActionPerformed_1($evt) {
    }
    public function formWindowLostFocus_1($evt) {
        $this->logUtil->putF_3('Nothing', $this, 'focusLost');
    }
    public function formWindowGainedFocus_1($evt) {
        if ($this->stopOnFocusJCheckBoxMenuItem->isSelected_0()) {
            $this->logUtil->putF_3('Stopping', $this, 'focusGained');
            if (($this->runnableInterface !== null)) {
                $this->runnableInterface->setRunning_1(false);
            }
        }
    }
    public function formFocusLost_1($evt) {
    }
    public function formFocusGained_1($evt) {
    }
    public function inputAutomationModuleJListValueChanged_1($evt) {
        try {
            $gameAutomationRobotModuleNameString = $this->inputAutomationModuleJList->getSelectedValue_0();
            if (($gameAutomationRobotModuleNameString !== null)) {
                $this->inputAutomationModuleInterface = $this->inputAutomationModuleFactory->getInstance_1($gameAutomationRobotModuleNameString);
                $this->getAutomationModuleConfigurationJPanel_0()->removeAll_0();
                $layout = $this->getAutomationModuleConfigurationJPanel_0()->getLayout_0();
                $layout->setHorizontalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 395, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->inputAutomationModuleInterface->getConfigurationJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
                $layout->setVerticalGroup_1($layout->createParallelGroup_1(\javax\swing\GroupLayout::$Alignment->LEADING)->addGap_3(0, 256, \java\lang\Short::$MAX_VALUE)->addComponent_4($this->inputAutomationModuleInterface->getConfigurationJPanel_0(), \javax\swing\GroupLayout::$PREFERRED_SIZE, \javax\swing\GroupLayout::$DEFAULT_SIZE, \javax\swing\GroupLayout::$PREFERRED_SIZE));
                $this->gameRobotJTabbedPane->setEnabledAt_2(1, true);
                $this->logUtil->putF_3((('Setting Module: ' . \JR::s($gameAutomationRobotModuleNameString)) . ' and Configuration JPanel'), $this, 'gameAutomationRobotModuleJListValueChanged');
            } else {
                $this->logUtil->putF_3('Module name was null', $this, 'gameAutomationRobotModuleJListValueChanged');
                $this->gameRobotJTabbedPane->setEnabledAt_2(1, false);
            }
        } catch (\Throwable $jxN91852) {
            $jcN91852 = \JR::caught($jxN91852);
            if (($jcN91852 instanceof \java\lang\Exception)) {
                $e = $jcN91852;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'gameAutomationRobotModuleJListValueChanged', $e);
            } else {
                throw $jxN91852;
            }
        }
    }
    public function stopJMenuItemActionPerformed_1($evt) {
        if (($this->runnableInterface !== null)) {
            $this->runnableInterface->setRunning_1(false);
        } else {
            $this->noModuleSelectedJDialog->setVisible_1(true);
            $this->noModuleSelectedJDialog->setLocationRelativeTo_1($this);
        }
    }
    public function startJMenuItemActionPerformed_1($evt) {
        try {
            $this->logUtil->putF_3('Starting', $this, 'startJMenuItemActionPerformed');
            if (($this->inputAutomationModuleInterface !== null)) {
                $this->runnableInterface = $this->inputAutomationModuleInterface->getInstance_0();
                if (($this->runnableInterface !== null)) {
                    $this->thread = (new \java\lang\Thread())->jinit_Thread_1($this->runnableInterface);
                    $this->thread->setPriority_1(\JR::i32(\java\lang\Thread::$MIN_PRIORITY + 1));
                    $this->thread->start_0();
                } else {
                    $this->logUtil->putF_3('Runnnable was null', $this, 'startJMenuItemActionPerformed');
                    $this->noModuleSelectedJDialog->setVisible_1(true);
                    $this->noModuleSelectedJDialog->setLocationRelativeTo_1($this);
                }
            } else {
                $this->logUtil->putF_3('InputAutomationModuleInterface was null', $this, 'startJMenuItemActionPerformed');
                $this->noModuleSelectedJDialog->setVisible_1(true);
                $this->noModuleSelectedJDialog->setLocationRelativeTo_1($this);
            }
        } catch (\Throwable $jxN92961) {
            $jcN92961 = \JR::caught($jxN92961);
            if (($jcN92961 instanceof \java\lang\Exception)) {
                $e = $jcN92961;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'startJMenuItemActionPerformed', $e);
            } else {
                throw $jxN92961;
            }
        }
    }
    public static function getInstance_0() {
        return self::$INPUTAUTOMATION_JFRAME;
    }
    public static function destroy_0() {
        self::$INPUTAUTOMATION_JFRAME->setVisible_1(false);
    }
    public static function create_1($inputAutomationBundleActivatorListenerInterface) {
        \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0();
        $appUrlGlobals = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
        $appUrlGlobals->setWebappPath_1('G:/mnt/bc/mydev/work_automation/automation/run/');
        \org\allbinary\globals\URLGLOBALS::init_1($appUrlGlobals);
        \org\allbinary\logic\system\loader\WebappClassLoaderInfo::setLoader_1(\JR::getClass($appUrlGlobals)->getClassLoader_0());
        \java\awt\EventQueue::invokeLater_1((new \org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_create_1())->jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1_1($inputAutomationBundleActivatorListenerInterface));
    }
    public static function main_1($args) {
        \org\allbinary\input\automation\InputAutomationJFrame::create_1(null);
    }
    public function getAutomationModuleConfigurationJPanel_0() {
        return $this->automationModuleConfigurationJPanel;
    }
    public function setAutomationModuleConfigurationJPanel_1($automationModuleConfigurationJPanel) {
        $this->automationModuleConfigurationJPanel = $automationModuleConfigurationJPanel;
    }
    public function onAdd_1_InputAutomationRobotChangeEvent($inputAutomationRobotChangeEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onAdd');
            \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->add_1($inputAutomationRobotChangeEvent->getInputAutomationRobotInterfaceWrapper_0()->getInputRobotInterface_0());
        } catch (\Throwable $jxN94246) {
            $jcN94246 = \JR::caught($jxN94246);
            if (($jcN94246 instanceof \java\lang\Exception)) {
                $e = $jcN94246;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onAdd', $e);
            } else {
                throw $jxN94246;
            }
        }
    }
    public function onRemove_1_InputAutomationRobotChangeEvent($inputAutomationRobotChangeEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onRemove');
            \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->add_1($inputAutomationRobotChangeEvent->getInputAutomationRobotInterfaceWrapper_0()->getInputRobotInterface_0());
        } catch (\Throwable $jxN94508) {
            $jcN94508 = \JR::caught($jxN94508);
            if (($jcN94508 instanceof \java\lang\Exception)) {
                $e = $jcN94508;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onRemove', $e);
            } else {
                throw $jxN94508;
            }
        }
    }
    public function onAdd_1_InputAutomationConfigurationModuleChangeEvent($inputAutomationConfigurationChangeEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onAdd');
            $this->inputAutomationModuleConfigurations->add_1($inputAutomationConfigurationChangeEvent->getInputAutomationModuleConfiguration_0());
            $this->init_0();
        } catch (\Throwable $jxN94770) {
            $jcN94770 = \JR::caught($jxN94770);
            if (($jcN94770 instanceof \java\lang\Exception)) {
                $e = $jcN94770;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onAdd', $e);
            } else {
                throw $jxN94770;
            }
        }
    }
    public function onRemove_1_InputAutomationConfigurationModuleChangeEvent($inputAutomationConfigurationChangeEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onRemove');
            $inputAutomationConfiguration = \org\allbinary\input\automation\configuration\InputAutomationConfigurationFactory::getInstance_0()->inputAutomationConfiguration;
            $inputAutomationModuleConfigurationList = $inputAutomationConfiguration->getInputAutomationModuleConfigurationList_0();
            if (($inputAutomationModuleConfigurationList === null)) {
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->putF_3(('inputAutomationModuleConfigurationList: ' . \JR::str($inputAutomationModuleConfigurationList)), $this, $commonStrings->INIT);
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
            }
            $inputAutomationModuleConfigurations = (new \org\allbinary\input\automation\module\configuration\InputAutomationModuleConfigurations())->jinit_InputAutomationModuleConfigurations_1($inputAutomationConfiguration->getInputAutomationModuleConfigurationList_0());
            $inputAutomationModuleConfigurations->remove_1($inputAutomationConfigurationChangeEvent->getInputAutomationModuleConfiguration_0());
            $this->init_0();
        } catch (\Throwable $jxN95038) {
            $jcN95038 = \JR::caught($jxN95038);
            if (($jcN95038 instanceof \java\lang\Exception)) {
                $e = $jcN95038;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onRemove', $e);
            } else {
                throw $jxN95038;
            }
        }
    }
    public function onAdd_1($a1) {
        if (\JR::isA($a1, 'InputAutomationRobotChangeEvent')) {
            return $this->onAdd_1_InputAutomationRobotChangeEvent($a1);
        }
        if (\JR::isA($a1, 'InputAutomationConfigurationModuleChangeEvent')) {
            return $this->onAdd_1_InputAutomationConfigurationModuleChangeEvent($a1);
        }
        return $this->onAdd_1_InputAutomationRobotChangeEvent($a1);
    }
    public function onRemove_1($a1) {
        if (\JR::isA($a1, 'InputAutomationRobotChangeEvent')) {
            return $this->onRemove_1_InputAutomationRobotChangeEvent($a1);
        }
        if (\JR::isA($a1, 'InputAutomationConfigurationModuleChangeEvent')) {
            return $this->onRemove_1_InputAutomationConfigurationModuleChangeEvent($a1);
        }
        return $this->onRemove_1_InputAutomationRobotChangeEvent($a1);
    }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1 extends \java\lang\Object_ implements \java\awt\event\WindowFocusListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1();
            $this->jouter = $jouter;
            return $this;
        }
        public function windowGainedFocus_1($evt) {
            $this->jouter->formWindowGainedFocus_1($evt);
        }
        public function windowLostFocus_1($evt) {
            $this->jouter->formWindowLostFocus_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2 extends \java\awt\event\FocusAdapter {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2_1($jouter) {
            $this->jinit_FocusAdapter_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2();
            $this->jouter = $jouter;
            return $this;
        }
        public function focusGained_1($evt) {
            $this->jouter->formFocusGained_1($evt);
        }
        public function focusLost_1($evt) {
            $this->jouter->formFocusLost_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3 extends \java\lang\Object_ implements \javax\swing\event\ListSelectionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3();
            $this->jouter = $jouter;
            return $this;
        }
        public function valueChanged_1($evt) {
            $this->jouter->inputAutomationModuleJListValueChanged_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->startJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->stopJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->optionsJMenuActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->stopOnFocusJCheckBoxMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->helpJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->updatesJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->subscriptionJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->modulesJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12 extends \java\lang\Object_ implements \java\awt\event\ActionListener {
    public $jouter = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12_1($jouter) {
            $this->jinit_Object_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12();
            $this->jouter = $jouter;
            return $this;
        }
        public function actionPerformed_1($evt) {
            $this->jouter->aboutJMenuItemActionPerformed_1($evt);
        }
}

class InputAutomationJFrame_InputAutomationJFrame_Anon_create_1 extends \org\allbinary\thread\ARunnable {
    public $inputAutomationBundleActivatorListenerInterface = null;
    public static $jci_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1 = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1) {
            return;
        }
        self::$jci_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1 = true;
    }

    public function initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1() {
        return $this;
    }
        public function jinit_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1_1($inputAutomationBundleActivatorListenerInterface) {
            $this->jinit_ARunnable_0();
            $this->initFields_InputAutomationJFrame_InputAutomationJFrame_Anon_create_1();
            $this->inputAutomationBundleActivatorListenerInterface = $inputAutomationBundleActivatorListenerInterface;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            try {
                $logUtil->putF_3('Running', $this, $commonStrings->RUN);
                \org\allbinary\input\automation\InputAutomationJFrame::$INPUTAUTOMATION_JFRAME = (new \org\allbinary\input\automation\InputAutomationJFrame())->jinit_InputAutomationJFrame_0();
                \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->addListener_1(\org\allbinary\input\automation\InputAutomationJFrame::getInstance_0());
                if (($this->inputAutomationBundleActivatorListenerInterface !== null)) {
                    $this->inputAutomationBundleActivatorListenerInterface->registerAsService_0();
                    $this->inputAutomationBundleActivatorListenerInterface->useServices_0();
                }
                \org\allbinary\input\automation\InputAutomationJFrame::$INPUTAUTOMATION_JFRAME->setVisible_1(true);
            } catch (\Throwable $jxN98798) {
                $jcN98798 = \JR::caught($jxN98798);
                if (($jcN98798 instanceof \java\lang\Exception)) {
                    $e = $jcN98798;
                $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
                } else {
                    throw $jxN98798;
                }
            }
        }
}

\org\allbinary\input\automation\InputAutomationJFrame::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_1::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_2::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_3::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_4::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_5::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_6::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_7::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_8::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_9::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_10::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_11::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_initComponents_12::jclinit();
\org\allbinary\input\automation\InputAutomationJFrame_InputAutomationJFrame_Anon_create_1::jclinit();

