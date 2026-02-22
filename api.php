<?php

require_once("sdk/vendor/autoload.php");
require_once('sdk/obs-autoloader.php');


// 声明命名空间
use Obs\ObsClient;


	class ObsStorageObjectApi
	{
		private $bucket;
		private $client;


		public function __construct($option) {
			$option = is_array($option) ? $option : [];
			$this->bucket = $option['bucket'] ?? '';
			// 创建ObsClient实例
            $this->client = new ObsClient([
                'key' => $option['obs_key'] ?? '',
                'secret' => $option['obs_secret'] ?? '',
                'endpoint' => !empty($option['endpoint']) ? $option['endpoint'] : 'obs.cn-east-2.myhuaweicloud.com'
            ]);
		}


		public function Upload($key, $localFilePath) {
		    try{
                $this->client -> putObject([
                    'Bucket' => $this->bucket,
                    'Key' => $key,
                    'SourceFile' => $localFilePath
                ]);
                return True;
            } catch (Obs\ObsException $obsException) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('WPOBS Upload failed: ' . $obsException->getMessage());
                }
                return False;
            }
		}


		public function Delete($keys) {
		    try{
                $this->client->deleteObject ( [
                    'Bucket' => $this->bucket,
                    'Key' => $keys
                ] );
                return True;
            } catch (Obs\ObsException $obsException) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('WPOBS Delete failed: ' . $obsException->getMessage());
                }
		        return False;
            }
		}

		/**
		 * 批量删除对象，华为云 OBS 单次最多 1000 个
		 * @param array $keys 要删除的 Key 数组
		 * @return bool
		 */
		public function DeleteBatch($keys) {
		    if (empty($keys)) {
		        return True;
		    }
		    $chunks = array_chunk($keys, 1000);
		    foreach ($chunks as $chunk) {
		        $objects = array();
		        foreach ($chunk as $key) {
		            $objects[] = array('Key' => $key);
		        }
		        try {
		            $this->client->deleteObjects([
		                'Bucket' => $this->bucket,
		                'Objects' => $objects
		            ]);
		        } catch (Obs\ObsException $obsException) {
		            if (defined('WP_DEBUG') && WP_DEBUG) {
		                error_log('WPOBS DeleteBatch failed: ' . $obsException->getMessage());
		            }
		            return False;
		        }
		    }
		    return True;
		}


		public function hasExist($key) {
		    try {
                $this->client -> getObjectMetadata([
                    'Bucket' => $this->bucket,
                    'Key' => $key
                ]);
                return True;
            } catch (Obs\ObsException $obsException) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('WPOBS hasExist failed: ' . $obsException->getMessage());
                }
                return False;
            }
		}


        function __destruct() {
            $this->client->close();
        }
	}
