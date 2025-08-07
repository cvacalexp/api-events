FROM rtl-docker-release.artifactory.dhl.com/php-73-sqlsrvr:op3-mx

USER root

ENV DOCUMENTROOT=/public

COPY . /opt/app-root/src

COPY ./deploy/supervisor /usr/local/etc/supervisord.conf.d

WORKDIR /opt/app-root/src

RUN chmod 775 -R /opt/app-root/src && chown -R 0:0 /opt/app-root/src

USER 1001

CMD $STI_SCRIPTS_PATH/run
