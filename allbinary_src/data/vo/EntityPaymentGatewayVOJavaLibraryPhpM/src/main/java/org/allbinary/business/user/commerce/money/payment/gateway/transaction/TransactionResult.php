<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\transaction;

class TransactionResult extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\money\payment\gateway\transaction\TransactionResultInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $keyValuePairs = null;
    public $result = null;
    public static $jci_TransactionResult = false;

    public static function jclinit() {
        if (self::$jci_TransactionResult) {
            return;
        }
        self::$jci_TransactionResult = true;
    }

    public function initFields_TransactionResult() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_TransactionResult_1_String($result) {
        $this->jinit_Object_0();
        $this->initFields_TransactionResult();
        try {
            $this->result = $result;
            $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\string\CommonSeps::getInstance_0()->AMPERSAND);
            $tokens = $tokenizer->getTokensFromString_2($result, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            $tokenizer2 = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\string\CommonSeps::getInstance_0()->EQUALS);
            $hashtable = $tokenizer2->getTokens_1($tokens);
            $this->keyValuePairs->putAll_1($hashtable);
        } catch (\Throwable $jxN69574) {
            $jcN69574 = \JR::caught($jxN69574);
            if (($jcN69574 instanceof \java\lang\Exception)) {
                $e = $jcN69574;
            $exceptionMessage = 'TransactionResult Constructor Failed';
            $this->logUtil->putF_3($exceptionMessage, $this, $this->commonStrings->CONSTRUCTOR);
            } else {
                throw $jxN69574;
            }
        }
        return $this;
    }
    public function jinit_TransactionResult_1_HashMap($keyValuePairs) {
        $this->jinit_Object_0();
        $this->initFields_TransactionResult();
        $keyValuePairs = $keyValuePairs;
        $this->result = 'Needs to have the hashmap converted to string for other constructor';
        return $this;
    }
    public function toString_0() {
        return $this->result;
    }
    public function toHashMap_0() {
        return $this->keyValuePairs;
    }
    public function getAllPossibleKeys_0() {
        $paymentTransactionKeysFactory = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0();
        $verisignResponseKeys = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->RESULT));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->PNREF));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->RESPMSG));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->AUTHCODE));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->AVSADDR));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->AVSZIP));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->ORIGRESULT));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->STATUS));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->FRAUDCODE));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->FRAUDMSG));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->ERRCODE));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->SCORE));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->REASON1));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->REASON2));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->REASON3));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION1));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION2));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION3));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION4));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION5));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION6));
        $verisignResponseKeys->add_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION7));
        return $verisignResponseKeys;
    }
    public function getValues_0() {
        $keyVector = $this->getAllPossibleKeys_0();
        $valueVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $keyVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $key = $keyVector->get_1($i);
            if ($this->keyValuePairs->containsKey_1($key)) {
                $valueVector->add_1($this->keyValuePairs->get_1($key));
            } else {
                $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
                $valueVector->add_1($stringUtil->EMPTY_STRING);
            }
        }
        return $valueVector;
    }
    public function getPnRef_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->PNREF));
    }
    public function getRespMsg_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->RESPMSG));
    }
    public function getResult_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->RESULT));
    }
    public function getScore_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->SCORE));
    }
    public function getStatus_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->STATUS));
    }
    public function getFraudCode_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->FRAUDCODE));
    }
    public function getFraudMsg_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->FRAUDMSG));
    }
    public function getOrigResult_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->ORIGRESULT));
    }
    public function getAvsAddr_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->AVSADDR));
    }
    public function getAvsZip_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->AVSZIP));
    }
    public function getErrCode_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->ERRCODE));
    }
    public function getException1_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION1));
    }
    public function getException2_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION2));
    }
    public function getException3_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION3));
    }
    public function getException4_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION4));
    }
    public function getException5_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION5));
    }
    public function getException6_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION6));
    }
    public function getException7_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->EXCEPTION7));
    }
    public function getReason1_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->REASON1));
    }
    public function getReason2_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->REASON2));
    }
    public function getReason3_0() {
        return $this->keyValuePairs->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0()->REASON3));
    }
    public function jinit_TransactionResult_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_TransactionResult_1_String($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_TransactionResult_1_HashMap($a1);
        }
        return $this->jinit_TransactionResult_1_String($a1);
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\transaction\TransactionResult::jclinit();

