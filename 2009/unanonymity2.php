<html>
  <head><script type="text/javascript" src="https://web-static.archive.org/_static/js/bundle-playback.js?v=t1Bf4PY_" charset="utf-8"></script>
<script type="text/javascript" src="https://web-static.archive.org/_static/js/wombat.js?v=txqj7nKC" charset="utf-8"></script>
<script>window.RufflePlayer=window.RufflePlayer||{};window.RufflePlayer.config={"autoplay":"on","unmuteOverlay":"hidden"};</script>
<script type="text/javascript" src="https://web-static.archive.org/_static/js/ruffle/ruffle.js"></script>
<script type="text/javascript">
  __wm.init("https://web.archive.org/web");
  __wm.wombat("http://www.whispr.dev:80/wp-content/uploads/unanonymityphp_0_3.txt","20091223023132","https://web.archive.org/","web","https://web-static.archive.org/_static/",
	      "1261535492");
</script>
<link rel="stylesheet" type="text/css" href="https://web-static.archive.org/_static/css/banner-styles.css?v=S1zqJCYt" />
<link rel="stylesheet" type="text/css" href="https://web-static.archive.org/_static/css/iconochive.css?v=qtvMKcIJ" />
<!-- End Wayback Rewrite JS Include -->

  </head>

  <style type="text/css">
    p#coloured1
    {
      background: #e7e2e2;
      padding: 20px;
    }

    a
    {
      text-decoration: none;
      color: #273F49;
    }

    a:active
    {
      text-decoration: none;
      color: #cccccc
    }

    a:visited
    {
      text-decoration: none;
      color: #0000ff
    }

    .probe
    {
      display:none;
    }


  </style>


  <script type="text/javascript">
    var isIE = document.all;
    var maxScanRunTime = 5000;
    var guesses = new Array(32);
    var addr;
    var host;
    var ip;
    var netIP;

    lanScanner = {timeout:1, probes:0};





    /*
     * Iframe connection handler.
     *
     */

    lanScanner.handleConnection = function(portObj)
    {
      if(portObj.init == 1) 
      {
        if(isIE) 
        {
          portObj.end = new Date().getTime();		
          if(portObj.end - portObj.start > maxScanRunTime)
          {			
            document.body.removeChild(portObj);
            return false;			
          }
        }	

        var obj = portObj.store;
        obj.status = 'Open';			
        lanScanner.append(obj);
        document.body.removeChild(portObj);
      } else {
        portObj.start = new Date().getTime();
      }
    }






    /*
     * Return an IP address' C network address.
     *
     */

    function calculateCNet(localIP)
    {
      var regexp = /^(\d{1,3}\.\d{1,3}\.\d{1,3}\.)\d{1,3}$/

      if(regexp.test(localIP))
      {
        return(RegExp.$1);
      }
    }





    /*
     * Start the LAN scan
     *
     */

    function startLANScan() 
    {
      var counter = 0;		
      var obj, portObj;
      var guessesLen = guesses.length;


      for(counter = 0; counter < guessesLen; counter++) 
      {
        obj = guesses[counter];
        currentPort = obj.port;
        currentAddress = obj.host + ':' + currentPort;
        portObj = document.getElementById('connection' + counter);
        portObj.src = currentAddress;
        portObj.store = obj;
        portObj.init = 1;
        document.body.appendChild(portObj);				
      }
    }





    /*
     * Append a text line to the output.
     *
     */

    lanScanner.append = function(obj)
    {
      this.timeout = 0;
      var result = '';

      result += '<div style=\"background: #e7e2e2\">' + obj.host+':' + obj.port + ' (' + this.getPortName(obj.port) + ')</div>\n';

      document.getElementById('results').innerHTML += result;
    }





    /*
     * Map ports to port names
     *
     */

    lanScanner.getPortName = function(port)
    {
      var portNames = {'HTTP':80,'FTP':21, 'HTTPS':443};
      var portName;

      for( portName in portNames) 
      {
        if(portNames[portName] == port)
        {
          return(portName);
        }
      }

      return 'Unknown';
    }





    /*
     * Establish all connections to hosts which you want to scan.
     *
     */

    function buildConnections() 
    {
      var guessesLen = guesses.length;
      var counter = 0
      var TempHost;
//      var CNet = calculateCNet(window.location.host);
      var CNet = calculateCNet(netIP);



      /*
       * Construct array with required connection information.
       *
       */

      for (counter = 0; counter < guessesLen; counter++)
      {
        TempHost = 'http://' + CNet + counter;
        guesses[counter] = {host:TempHost, port:80};
      }



      /*
       * Set up the required Iframes.
       *
       */

      for(counter = 0; counter < guessesLen; counter++) 
      {
        document.write('<iframe class="probe" name="connection' + counter + '" id="connection' + counter + '" onload="lanScanner.handleConnection(this);"></iframe>');
      }
    }



  </script>

  <body>
    <h3>Unanonymity 0.3.1</h3>
    <b>Tool name</b>   : Unanonymity<br>
    <b>Description</b> : Unanonymity is a PHP script that collects all user data on the web server <br>
side and also on the web client side to show what information the server owner can see <br>
from the user if they want.<br>
    <br>
    <b>Version</b>     : 0.3.1<br>
    <b>OS</b>          : Firefox 3.0.7 on Windows XP<br>
    <b>Todo</b>        : Javascript portscanner<br>
    <br>
    <br>
    <br>
    <br>
    <h3>Server side information</h3>
    <br>
    <?

      /*
       * Servier side information gathering
       *
       */

      $gRemoteAddr = $_SERVER['HTTP_X_FORWARDED_FOR']?$_SERVER['HTTP_X_FORWARDED_FOR']:$_SERVER['REMOTE_ADDR'];
      $gRemoteHostname = gethostbyaddr($gRemoteAddr);
      $gRemotePort = $_SERVER['REMOTE_PORT'];
      $gUserAgent = $_SERVER['HTTP_USER_AGENT'];
      $gRefererPage = $_SERVER['HTTP_REFERER'];
      $gHTTPAccept = $_SERVER['HTTP_ACCEPT'];
      $gHTTPAcceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'];
      $gHTTPAcceptEncoding = $_SERVER['HTTP_ACCEPT_ENCODING'];
      $gHTTPAcceptCharset = $_SERVER['HTTP_ACCEPT_CHARSET'];
      $gProxyXForwarded = $_SERVER['HTTP_X_FORWARDED_FOR'];
      $gProxyForwarded = $_SERVER['HTTP_FORWARDED'];
      $gProxyClientIP = $_SERVER['HTTP_CLIENT_IP'];
      $gProxyVia = $_SERVER['HTTP_VIA'];
      $gProxyConnection = $_SERVER['HTTP_PROXY_CONNECTION'];
    ?>
    <p id="coloured1">
    <?
      echo "<b>Your IP address</b> : $gRemoteAddr<br>\n";
      echo "<b>Your hostname</b> : $gRemoteHostname<br>\n";
      echo "<b>Your source port</b> : $gRemotePort<br>\n";
    ?&gt;</p>
      <br>
      <p id="coloured1">
    <?
      echo "<b>Your user agent</b> : $gUserAgent<br>\n";
      echo "<b>Referer page</b> : $gRefererPage<br>\n";
      echo "<b>HTTP Accept</b> : $gHTTPAccept<br>\n";
      echo "<b>HTTP Accept language</b> : $gHTTPAcceptLanguage<br>\n";
      echo "<b>HTTP Accept encoding</b> : $gHTTPAcceptEncoding<br>\n";
      echo "<b>HTTP Accept charset</b> : $gHTTPAcceptCharset<br>\n";
    ?&gt;</p>
      <br>
      <p id="coloured1">
    <?
      echo "<b>Proxy XFORWARDED</b> : $gProxyXForwarded<br>\n";
      echo "<b>Proxy Forwarded</b> : $gProxyForwarded<br>\n";
      echo "<b>Proxy client IP</b> : $ggProxyClientIP<br>\n";
      echo "<b>Proxy via</b> : $gProxyVia<br>\n";
      echo "<b>Proxy Proxy connection</b> : $gProxyConnection<br>\n";
    ?&gt;
    </p>

    <br>
    <br>
    <br>
    <h3>Hardware information</h3>
    <p id="coloured1">
      <script>
        document.write("<b>Browser name</b> : ", navigator.appName, "<br>\n");
        document.write("<b>Browser version</b> : ", navigator.appCodeName, "<br>\n");
        document.write("<b>Platform</b> : ", navigator.platform, "<br>\n");
        document.write("<b>History entries</b> : ", history.length, "<br>\n");
        document.write("<b>Screen size</b> : ", screen.width," x ",screen.height, " x ", screen.colorDepth, " bpp (available for browser: ", window.screen.availWidth, " x ", window.screen.availHeight, ")<br>\n");
      </script>
    </p>
    <br>
    <br>
    <h3>Networking information</h3>
    <p id="coloured1">
      <script>
        if (navigator.javaEnabled()) 
        {
          host = window.location.host;
          port = window.location.port || 80;
          sock = new java.net.Socket();
          sock.bind(new java.net.InetSocketAddress('0.0.0.0', 0));
          sock.connect(new java.net.InetSocketAddress(host, (!port)?80:port));
          addr = sock.getLocalAddress();
          host = addr.getHostName();
          netIP = ip = addr.getHostAddress();
          document.write("<b>Local NIC address</b> : ", ip, " (hostname: ", host, ")<br>\n");
        }

        if (navigator.javaEnabled()) 
        {
          addr = java.net.InetAddress.getLocalHost();
          host = addr.getHostName();
          ip = addr.getHostAddress();
          document.write("<b>Localhost address via Java</b> : ", ip, " (hostname: ", host, ")<br>\n");
        }

        document.write("<b>Localhost via JavaScript</b> : ", window.location.host, "<br>\n");

      </script>
    </p>
    <br>
    <br>
    <h3>Installed plugins</h3>
    <p id="coloured1">
      <script>
        if (navigator.plugins.length)
        {
          for (i = 0; i < navigator.plugins.length; i++)
          {
            plugin = navigator.plugins[i];
            document.write(plugin.name, " (", plugin.filename, ")<br>\n");
          }
        }
      </script>
    </p>
    <br>
    <br>
    <br>
    <h3>Browser history</h3>
    <p id="coloured1">
      <script type="text/javascript">
        var websites = [
          "https://web.archive.org/web/20091223023132/http://ajaxian.com/",
          "https://web.archive.org/web/20091223023132/http://digg.com/",
          "https://web.archive.org/web/20091223023132/http://en.wikipedia.org/",
          "https://web.archive.org/web/20091223023132/http://english.aljazeera.net/HomePage",
          "https://web.archive.org/web/20091223023132/http://de.wikipedia.org/",
          "https://web.archive.org/web/20091223023132/http://login.yahoo.com/",
          "https://web.archive.org/web/20091223023132/http://mail.google.com/",
          "https://web.archive.org/web/20091223023132/http://mail.yahoo.com/",
          "https://web.archive.org/web/20091223023132/http://my.yahoo.com/",
          "https://web.archive.org/web/20091223023132/http://reddit.com/",
          "https://web.archive.org/web/20091223023132/http://seoblackhat.com",
          "https://web.archive.org/web/20091223023132/http://slashdot.org/",
          "https://web.archive.org/web/20091223023132/http://techfoolery.com/",
          "https://web.archive.org/web/20091223023132/http://weblogs.asp.net/jezell/",
          "https://web.archive.org/web/20091223023132/http://www.amazon.com/",
          "https://web.archive.org/web/20091223023132/http://www.aol.com/",
          "https://web.archive.org/web/20091223023132/http://www.apple.com/",
          "https://web.archive.org/web/20091223023132/http://www.ask.com/",
          "https://web.archive.org/web/20091223023132/http://www.bankofamerica.com/",
          "https://web.archive.org/web/20091223023132/http://www.bankone.com/",
          "https://web.archive.org/web/20091223023132/http://www.bing.com/",
          "https://web.archive.org/web/20091223023132/http://www.blackhat.com/",
          "https://web.archive.org/web/20091223023132/http://www.blogger.com/",
          "https://web.archive.org/web/20091223023132/http://www.bloglines.com/",
          "https://web.archive.org/web/20091223023132/http://www.bofa.com/",
          "https://web.archive.org/web/20091223023132/http://www.capitalone.com/",
          "https://web.archive.org/web/20091223023132/http://www.cenzic.com",
          "https://web.archive.org/web/20091223023132/http://www.cgisecurity.com",
          "https://web.archive.org/web/20091223023132/http://www.chase.com/",
          "https://web.archive.org/web/20091223023132/http://www.citibank.com/",
          "https://web.archive.org/web/20091223023132/http://www.comerica.com/",
          "https://web.archive.org/web/20091223023132/http://www.craiglist.org/",
          "https://web.archive.org/web/20091223023132/http://www.e-gold.com/",
          "https://web.archive.org/web/20091223023132/http://www.ebay.com/",
          "https://web.archive.org/web/20091223023132/http://www.etrade.com/",
          "https://web.archive.org/web/20091223023132/http://www.expedia.com/",
          "https://web.archive.org/web/20091223023132/http://www.flickr.com/",
          "https://web.archive.org/web/20091223023132/http://www.go.com/",
          "https://web.archive.org/web/20091223023132/http://www.google.ca/",
          "https://web.archive.org/web/20091223023132/http://www.google.com/",
          "https://web.archive.org/web/20091223023132/http://www.google.com.br/",
          "https://web.archive.org/web/20091223023132/http://www.google.ch/",
          "https://web.archive.org/web/20091223023132/http://www.google.cn/",
          "https://web.archive.org/web/20091223023132/http://www.google.co.jp/",
          "https://web.archive.org/web/20091223023132/http://www.google.de/",
          "https://web.archive.org/web/20091223023132/http://www.google.es/",
          "https://web.archive.org/web/20091223023132/http://www.google.fr/",
          "https://web.archive.org/web/20091223023132/http://www.hattrick.org/",
          "https://web.archive.org/web/20091223023132/http://www.hsbc.com/",
          "https://web.archive.org/web/20091223023132/http://www.hi5.com/",
          "https://web.archive.org/web/20091223023132/http://www.icq.com/",
          "https://web.archive.org/web/20091223023132/http://www.imdb.com/",
          "https://web.archive.org/web/20091223023132/http://www.imageshack.us/",
          "https://web.archive.org/web/20091223023132/http://www.jailbabes.com",
          "https://web.archive.org/web/20091223023132/http://www.linkedin.com/",
          "https://web.archive.org/web/20091223023132/http://www.tagged.com/",
          "https://web.archive.org/web/20091223023132/http://www.globo.com/",
          "https://web.archive.org/web/20091223023132/http://www.megavideo.com/",
          "https://web.archive.org/web/20091223023132/http://www.kino.to/",
          "https://web.archive.org/web/20091223023132/http://www.google.ru/",
          "https://web.archive.org/web/20091223023132/http://www.friendster.com/",
          "https://web.archive.org/web/20091223023132/http://www.nytimes.com/",
          "https://web.archive.org/web/20091223023132/http://www.megaclick.com/",
          "https://web.archive.org/web/20091223023132/http://www.mininova.org/",
          "https://web.archive.org/web/20091223023132/http://www.thepiratebay.org/",
          "https://web.archive.org/web/20091223023132/http://www.netlog.com/",
          "https://web.archive.org/web/20091223023132/http://www.orkut.com/",
          "https://web.archive.org/web/20091223023132/http://www.megacafe.com/",
          "https://web.archive.org/web/20091223023132/http://www.answers.com/",
          "https://web.archive.org/web/20091223023132/http://www.scribd.com/",
          "https://web.archive.org/web/20091223023132/http://www.xing.com/",
          "https://web.archive.org/web/20091223023132/http://www.partypoker.com/",
          "https://web.archive.org/web/20091223023132/http://www.skype.com/",
          "https://web.archive.org/web/20091223023132/http://mail.google.com/",
          "https://web.archive.org/web/20091223023132/http://www.microsoft.com/",
          "https://web.archive.org/web/20091223023132/http://www.msn.com/",
          "https://web.archive.org/web/20091223023132/http://www.myspace.com/",
          "https://web.archive.org/web/20091223023132/http://www.ntobjectives.com",
          "https://web.archive.org/web/20091223023132/http://www.passport.net/",
          "https://web.archive.org/web/20091223023132/http://www.paypal.com/",
          "https://web.archive.org/web/20091223023132/http://www.photobucket.com/",
          "https://web.archive.org/web/20091223023132/http://www.pornhub.com/",
          "https://web.archive.org/web/20091223023132/http://www.reddit.com/",
          "https://web.archive.org/web/20091223023132/http://www.redtube.com/",
          "https://web.archive.org/web/20091223023132/http://www.sourceforge.net/",
          "https://web.archive.org/web/20091223023132/http://www.spidynamics.com",
          "https://web.archive.org/web/20091223023132/http://www.statefarm.com/",
          "https://web.archive.org/web/20091223023132/http://www.twitter.com/",
          "https://web.archive.org/web/20091223023132/http://www.usbank.com/",
          "https://web.archive.org/web/20091223023132/http://www.vkontakte.ru/",
          "https://web.archive.org/web/20091223023132/http://www.wachovia.com/",
          "https://web.archive.org/web/20091223023132/http://www.wamu.com/",
          "https://web.archive.org/web/20091223023132/http://www.watchfire.com",
          "https://web.archive.org/web/20091223023132/http://www.webappsec.org",
          "https://web.archive.org/web/20091223023132/http://www.wellsfargo.com/",
          "https://web.archive.org/web/20091223023132/http://www.whitehatsec.com",
          "https://web.archive.org/web/20091223023132/http://www.wordpress.com/",
          "https://web.archive.org/web/20091223023132/http://www.xanga.com/",
          "https://web.archive.org/web/20091223023132/http://www.yahoo.com/",
          "https://web.archive.org/web/20091223023132/http://seoblackhat.com/",
          "https://web.archive.org/web/20091223023132/http://www.alexa.com/",
          "https://web.archive.org/web/20091223023132/http://www.youtube.com/",
          "https://web.archive.org/web/20091223023132/https://banking.wellsfargo.com/",
          "https://web.archive.org/web/20091223023132/https://commerce.blackhat.com/",
          "https://web.archive.org/web/20091223023132/https://online.wellsfargo.com/",
        ];

        function revealHistory()
        {
          var color = "";
          var link = "";
          var counter = 0;


          for (counter = 0; counter < websites.length; counter++)
          {
            link = document.createElement("a");
            link.id = "id" + counter;
            link.href = websites[counter];
            link.innerHTML = websites[counter];
            document.body.appendChild(link);
            color = document.defaultView.getComputedStyle(link,null).getPropertyValue("color");
            document.body.removeChild(link);

            if (color == "rgb(0, 0, 255)")
              document.write(websites[counter], "<br>\n");


          } // end visited website loop
        } // end stealHistory method


        revealHistory();
      </script>
    </p>
    <br>
    <br>
    <br>

    <h3>Intranet host scan - <a href="javascript:startLANScan();">Start now!</a></h3> (only the first 32 hosts in your subnet)
    <br>
    <div id="results">
      <script type="text/javascript">
        buildConnections();
      </script>
    </div>
    <br>
    <br>
    <br>

  </body>
</html>

<!--
     FILE ARCHIVED ON 02:31:32 Dec 23, 2009 AND RETRIEVED FROM THE
     INTERNET ARCHIVE ON 12:57:07 Feb 18, 2024.
     JAVASCRIPT APPENDED BY WAYBACK MACHINE, COPYRIGHT INTERNET ARCHIVE.

     ALL OTHER CONTENT MAY ALSO BE PROTECTED BY COPYRIGHT (17 U.S.C.
     SECTION 108(a)(3)).
-->
<!--
playback timings (ms):
  exclusion.robots: 0.152
  exclusion.robots.policy: 0.132
  cdx.remote: 0.223
  esindex: 0.02
  LoadShardBlock: 142.476 (6)
  PetaboxLoader3.datanode: 112.326 (7)
  PetaboxLoader3.resolve: 127.372 (2)
  load_resource: 117.497
-->