<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AndroidMediaPlayerWrapperListener extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $androidMediaPlayerWrapper = null;
    public $mOnBufferingUpdateListener = null;
    public $mOnPreparedListener = null;
    public $mOnErrorListener = null;
    public $mOnCompletionListener = null;
    public static $jci_AndroidMediaPlayerWrapperListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->androidMediaPlayerWrapper = \org\allbinary\media\audio\AndroidMediaPlayerWrapper::$NULL_ANDROID_MEDIA_PLAYER_WRAPPER;
        $this->mOnBufferingUpdateListener = (new \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener())->jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener_1($this, $this);
        $this->mOnPreparedListener = (new \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener())->jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener_1($this, $this);
        $this->mOnErrorListener = (new \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener())->jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener_1($this, $this);
        $this->mOnCompletionListener = (new \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener())->jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener_1($this, $this);
        return $this;
    }
    public function jinit_AndroidMediaPlayerWrapperListener_1($androidMediaPlayerWrapper) {
        $this->jinit_Object_0();
        $this->initFields_AndroidMediaPlayerWrapperListener();
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $this->androidMediaPlayerWrapper = $androidMediaPlayerWrapper;
            $mediaPlayer = $androidMediaPlayerWrapper->getMediaPlayer_0();
            $mediaPlayer->setOnCompletionListener_1($this->mOnCompletionListener);
            $mediaPlayer->setOnBufferingUpdateListener_1($this->mOnBufferingUpdateListener);
            $mediaPlayer->setOnPreparedListener_1($this->mOnPreparedListener);
            $mediaPlayer->setOnErrorListener_1($this->mOnErrorListener);
        } catch (\Throwable $jxN71583) {
            $jcN71583 = \JR::caught($jxN71583);
            if (($jcN71583 instanceof \java\lang\Exception)) {
                $e = $jcN71583;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN71583;
            }
        }
        return $this;
    }
}

class AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener extends \java\lang\Object_ implements \android\media\MediaPlayer_OnBufferingUpdateListener {
    public $jouter = null;
    public static $jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener() {
        return $this;
    }

    public function jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Object_0();
        $this->initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener();
        return $this;
    }
        public function onBufferingUpdate_2($mediaPlayer, $i) {
        }
}

class AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener extends \java\lang\Object_ implements \android\media\MediaPlayer_OnPreparedListener {
    public $jouter = null;
    public static $jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener() {
        return $this;
    }

    public function jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Object_0();
        $this->initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener();
        return $this;
    }
        public function onPrepared_1($mp) {
        }
}

class AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener extends \java\lang\Object_ implements \android\media\MediaPlayer_OnErrorListener {
    public $jouter = null;
    public static $jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener() {
        return $this;
    }

    public function jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Object_0();
        $this->initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener();
        return $this;
    }
        public function onError_3($mp, $what, $extra) {
            return false;
        }
}

class AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener extends \java\lang\Object_ implements \android\media\MediaPlayer_OnCompletionListener {
    public $jouter = null;
    public static $jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener() {
        return $this;
    }

    public function jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_Object_0();
        $this->initFields_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener();
        return $this;
    }
        public function onCompletion_1($mp) {
        }
}

class AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener extends \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener {
    public $jouter = null;
    public $ON_BUFFERING_UPDATE = null;
    public $androidMediaPlayerWrapperListener = null;
    public static $jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener() {
            $this->ON_BUFFERING_UPDATE = 'onBufferingUpdate()';
        return $this;
    }
        public function jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener_1($jouter, $androidMediaPlayerWrapperListener) {
            $this->jouter = $jouter;
            $this->jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener_0();
            $this->initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener();
            $this->androidMediaPlayerWrapperListener = $androidMediaPlayerWrapperListener;
            return $this;
        }
        public function onBufferingUpdate_2($mediaPlayer, $i) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Update buffer: ')->appendint_1($i)->append_1('%')->toString_0(), $this, $this->ON_BUFFERING_UPDATE);
            $this->androidMediaPlayerWrapperListener->androidMediaPlayerWrapper->update_1(\javax\microedition\media\PlayerListener_jstatics::$DEVICE_UNAVAILABLE);
        }
}

class AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener extends \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener {
    public $jouter = null;
    public $ON_PREPARE = null;
    public $androidMediaPlayerWrapperListener = null;
    public static $jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener() {
            $this->ON_PREPARE = 'onPrepare()';
        return $this;
    }
        public function jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener_1($jouter, $androidMediaPlayerWrapperListener) {
            $this->jouter = $jouter;
            $this->jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener_0();
            $this->initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener();
            $this->androidMediaPlayerWrapperListener = $androidMediaPlayerWrapperListener;
            return $this;
        }
        public function onPrepared_1($mp) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->putF_3($commonStrings->START, $this, $this->ON_PREPARE);
            $this->androidMediaPlayerWrapperListener->androidMediaPlayerWrapper->update_1(\javax\microedition\media\PlayerListener_jstatics::$DEVICE_AVAILABLE);
        }
}

class AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener extends \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener {
    public $jouter = null;
    public $ON_ERROR = null;
    public $androidMediaPlayerWrapperListener = null;
    public static $jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener() {
            $this->ON_ERROR = 'onError()';
        return $this;
    }
        public function jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener_1($jouter, $androidMediaPlayerWrapperListener) {
            $this->jouter = $jouter;
            $this->jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener_0();
            $this->initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener();
            $this->androidMediaPlayerWrapperListener = $androidMediaPlayerWrapperListener;
            return $this;
        }
        public function onError_3($mp, $what, $extra) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1('What: ')->appendint_1($what)->append_1(' Extra: ')->appendint_1($extra)->toString_0(), $this, $this->ON_ERROR);
            $this->androidMediaPlayerWrapperListener->androidMediaPlayerWrapper->update_1(\javax\microedition\media\PlayerListener_jstatics::$ERROR);
            return true;
        }
}

class AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener extends \org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener {
    public $jouter = null;
    public $ON_COMPLETE = null;
    public $androidMediaPlayerWrapperListener = null;
    public static $jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener = false;

    public static function jclinit() {
        if (self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener) {
            return;
        }
        self::$jci_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener = true;
    }

    public function initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener() {
            $this->ON_COMPLETE = 'onComplete()';
        return $this;
    }
        public function jinit_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener_1($jouter, $androidMediaPlayerWrapperListener) {
            $this->jouter = $jouter;
            $this->jinit_AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener_0();
            $this->initFields_AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener();
            $this->androidMediaPlayerWrapperListener = $androidMediaPlayerWrapperListener;
            return $this;
        }
        public function onCompletion_1($mp) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->putF_3($commonStrings->START, $this, $this->ON_COMPLETE);
            $this->androidMediaPlayerWrapperListener->androidMediaPlayerWrapper->update_1(\javax\microedition\media\PlayerListener_jstatics::$END_OF_MEDIA);
        }
}

\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnBufferingUpdateListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnPreparedListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnErrorListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_MediaPlayerOnCompletionListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnBufferingUpdateListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnPreparedListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnErrorListener::jclinit();
\org\allbinary\media\audio\AndroidMediaPlayerWrapperListener_AndroidMediaPlayerOnCompletionListener::jclinit();

