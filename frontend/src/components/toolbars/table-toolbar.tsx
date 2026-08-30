"use client";

import { TableIcon } from "lucide-react";
import React from "react";

import { Button } from "@/components/ui/button";
import {
	Tooltip,
	TooltipContent,
	TooltipTrigger,
} from "@/components/ui/tooltip";
import { cn } from "@/lib/utils";
import { useToolbar } from "@/components/toolbars/toolbar-provider";

/**
 * Tampoco hay botón de tabla en el registry de shadcn-tiptap — mismo patrón
 * que ImageToolbar, insertando la tabla 2x2 con encabezado (igual que
 * insertarTabla() en editor-punto.js).
 */
const TableToolbar = React.forwardRef<HTMLButtonElement, React.ComponentProps<typeof Button>>(
	({ className, onClick, children, ...props }, ref) => {
		const { editor } = useToolbar();

		return (
			<Tooltip>
				<TooltipTrigger asChild>
					<Button
						variant="ghost"
						size="icon"
						aria-label="Tabla"
						className={cn("h-8 w-8", className)}
						onClick={(e) => {
							editor?.chain().focus().insertTable({ rows: 2, cols: 2, withHeaderRow: true }).run();
							onClick?.(e);
						}}
						ref={ref}
						{...props}
					>
						{children || <TableIcon className="h-4 w-4" />}
					</Button>
				</TooltipTrigger>
				<TooltipContent>
					<span>Tabla</span>
				</TooltipContent>
			</Tooltip>
		);
	},
);

TableToolbar.displayName = "TableToolbar";

export { TableToolbar };
