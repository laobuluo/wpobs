=== wpobs ===

Contributors: laobuluo
Donate link: https://www.lezaiyun.com/donate/
Tags:WordPress对象存储,WordPress加速,华为云对象存储,华为云OBS
Requires at least: 4.5.0
Tested up to: 6.7.2
Stable tag: 3.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

== Description ==

WordPress同步附件内容远程至华为云对象存储中，实现网站数据与静态资源分离，提高网站加载速度。公众号：老蒋朋友圈。


## 插件特点

1. 支持自定义域名设置 可设置多级目录
2. 支持一键禁止缩略图
3. 支持自定义任意对象存储目录，一个存储桶可以多网站
4. 支持自动文件重命名
5. 支持本地和对象存储分离和同步
6. 优化重构加速上传

插件安装方法：[https://www.lezaiyun.com/1106.html](https://www.lezaiyun.com/1106.html)

## 网站支持

* [老蒋玩运营](https://www.laojiang.me/ "老蒋玩运营")

* [乐在云](https://www.lezaiyun.com/ "乐在云工作室")

* 欢迎加入插件和站长微信公众号：老蒋朋友圈（公众号）

== Installation ==

* 1、把插件文件夹上传到/wp-content/plugins/目录下<br />
* 2、在后台插件列表中激活插件<br />
* 3、在左侧菜单中输入华为云存储空间账户信息。<br />

== Frequently Asked Questions ==

* 1.当发现插件出错时，开启调试获取错误信息。
* 2.我们可以选择备份对象存储或者本地同时备份。
* 3.如果已有网站使用插件，插件调试没有问题之后，需要将原有本地静态资源上传到又拍云存储中，然后修改数据库原有固定静态文件链接路径。、
* 4.如果不熟悉使用这类插件的用户，一定要先备份，确保错误设置导致网站故障。

== Screenshots ==

1. screenshot-1.png

== Changelog ==

= 3.1 =
* 安全修复：SQL 注入防护（legacy_data_replace 使用 prepare）
* 性能优化：批量删除远程附件，减少 API 请求次数
* 性能优化：图片处理前置判断，避免不必要的正则
* PHP 兼容：仅支持 PHP 7.4+，兼容 PHP 8.x
* PHP 兼容：修复 SDK 可选参数顺序导致的 Deprecated 警告
* 界面优化：修复关注公众号区域布局错位
* 界面优化：移动端隐藏关注公众号区域
* 功能精简：移除图片处理功能
* 功能精简：移除一键替换华为云存储地址功能

= 2.1 =
* 完整的基于其他类似插件的模块调试兼容
* 调试兼容WP6.6.1版本优化

= 1.1 =
* 完整的基于其他类似插件的模块调试兼容
* 调试兼容WP5.7版本优化

= 1.0 =
* 基础功能

== Upgrade Notice ==

= 3.1 =
* 重要更新：需要 PHP 7.4 或更高版本。移除图片处理和一键替换功能，提升安全性与性能。