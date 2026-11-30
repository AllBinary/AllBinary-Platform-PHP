<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\queue;

class BasicEmailQueue extends \org\allbinary\logic\util\queue\BasicQueue implements \org\allbinary\logic\communication\smtp\queue\EmailQueueInterface {
    public $logUtil = null;
    public static $jci_BasicEmailQueue = false;
    public static $instance = null;
    public static $basicEmailQueue = null;

    public static function jclinit() {
        if (self::$jci_BasicEmailQueue) {
            return;
        }
        self::$jci_BasicEmailQueue = true;
        self::$instance = (new \org\allbinary\logic\communication\smtp\queue\BasicEmailQueue())->jinit_BasicEmailQueue_0();
    }

    public function initFields_BasicEmailQueue() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicEmailQueue_0() {
        $this->jinit_BasicQueue_0();
        $this->initFields_BasicEmailQueue();
        return $this;
    }
    public static function getInstance_0() {
        if ((self::$basicEmailQueue === null)) {
            self::$basicEmailQueue = (new \org\allbinary\logic\communication\smtp\queue\BasicEmailQueue())->jinit_BasicEmailQueue_0();
        }
        return self::$basicEmailQueue;
    }
    public function offer_1_EmailInterface($emailInterface) {
        $this->offer_1($emailInterface);
        $this->post_1($emailInterface);
        return true;
    }
    public function remove_1_EmailInterface($emailInterface) {
        $this->remove_1($emailInterface);
    }
    public function remove_0() {
        return null;
    }
    public function post_1($emailInterface) {
        if ($this->send_1($emailInterface)) {
            $this->remove_1($emailInterface);
            $this->processAllUnsent_0();
        }
    }
    public function processAllUnsent_0() {
        $size = $this->queueVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $emailInterface = $this->queueVector->get_1($index);
            if ($this->send_1($emailInterface)) {
                $this->remove_1($emailInterface);
                $this->processAllUnsent_0();
            }
        }
    }
    public function send_1($emailInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3(('Sending: ' . \JR::s($emailInterface->log_0())), $this, 'send');
            }
            \javax\mail\Transport::send_1($emailInterface->getMimeMessage_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3(('Email Send Debug: ' . \JR::s($emailInterface->getDebugInfo_0())), $this, 'send');
            }
            return true;
        } catch (\Throwable $jxN69371) {
            $jcN69371 = \JR::caught($jxN69371);
            if (($jcN69371 instanceof \java\lang\Exception)) {
                $e = $jcN69371;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->put_4(('Failed Email Send Debug: ' . \JR::s($emailInterface->getDebugInfo_0())), $this, 'send', $e);
            }
            return false;
            } else {
                throw $jxN69371;
            }
        }
    }
    public function offer_1_Any($a1) {
        return parent::offer_1($a1);
    }
    public function offer_1($a1) {
        if (\JR::isA($a1, 'EmailInterface')) {
            return $this->offer_1_EmailInterface($a1);
        }
        return $this->offer_1_Any($a1);
    }
    public function remove_1_Any($a1) {
        return parent::remove_1($a1);
    }
    public function remove_1($a1) {
        if (\JR::isA($a1, 'EmailInterface')) {
            return $this->remove_1_EmailInterface($a1);
        }
        return $this->remove_1_Any($a1);
    }
}

\org\allbinary\logic\communication\smtp\queue\BasicEmailQueue::jclinit();

