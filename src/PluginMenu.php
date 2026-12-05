<?php
namespace ProjectSoft;

class PluginMenu
{
	private $modx;
	
	private $event;
	
	private $params;
	
	private $permissionAccessInt = -1;
	
	public function __construct( \DocumentParser $modx )
	{
		$this->modx = $modx;
		$this->event = $this->modx->event;
		$this->params = $this->event->params;
		$id = isset( $this->params["id_module"] ) ? intval($this->params["id_module"]) : 0;
		$title = isset( $this->params["title"] ) ? (string) $this->params["title"] : "Меню";
		$sort = isset( $this->params["sort"] ) ? intval($this->params["sort"]) : 0;
		// Показать меню
		$show = isset( $this->params["show"] ) ? intval( $this->params["show"] ) : 0;
		$name = $this->event->name;
		switch( $name ):
			case "OnManagerMenuPrerender":
				// Разрешение на запуск модулей
				if( $this->modx->hasPermission( 'exec_module' ) ):
					// Если не админ
					if( $_SESSION['mgrRole']!=1 ):
						// Разрешение на запуск конкретного модуля
						$rs = $this->modx->db->select(
							'sma.usergroup,mg.member',
							$this->modx->getFullTableName("site_module_access") . " sma LEFT JOIN " . $this->modx->getFullTableName("member_groups") . " mg ON mg.user_group = sma.usergroup AND member='" . $this->modx->db->escape($this->modx->getLoginUserID()) . "'",
							"sma.module = '{$id}'"
						);
						while ( $row = $this->modx->db->getRow( $rs ) ):
							if( $row["usergroup"] && $row["member"] ):
								// Если у пользователя и у модуля есть разрешения
								$this->permissionAccessInt = 1;
							elseif ($this->permissionAccessInt==-1):
								// Резрешений нет
								$this->permissionAccessInt = 0;
							endif;
						endwhile;
					else:
						// Для админа всегда есть
						$this->permissionAccessInt = 1;
					endif;
					if( $this->permissionAccessInt ):
						$table = $this->modx->getFullTablename('site_modules');
						$result = $this->modx->db->select('id,icon,name,disabled', $table, "id = '$id'");
						if( $this->modx->db->getRecordCount( $result ) >= 1 ):
							if( $row = $this->modx->db->getRow( $result ) ):
								$disabled = intval($row["disabled"]);
								$strip = $this->modx->stripAlias($row["name"]);
								$icon = trim((string)$row["icon"]);
								$row["icon"] = $icon !== "" ? $icon : "fa fa-folder-open";
								if( !$disabled ):
									// Если показываем
									if($show):
										// Построение
										$menuparams = [
											$strip,
											'main',
											'<i class="' . $row["icon"]. '"></i>' . $title,
											'?a=112&id=' . $id,
											$strip,
											'',
											'',
											'main',
											0,
											$sort,
											''
										];
										$this->params['menu'][$strip] = $menuparams;
										$this->modx->event->output(serialize($this->params['menu']));
									endif;
								endif;
							endif;
						endif;
					endif;
				endif;
				break;
		endswitch;
	}
}